// Load Turnstile only when a visitor submits an email enquiry.
const verifyEnquiryHuman = (() => {
  const sitekey = '0x4AAAAAAHCHQ2l2Gh78KYl8';
  let loading;
  function getApi() {
    if (window.turnstile && typeof window.turnstile.render === 'function') {
      return Promise.resolve(window.turnstile);
    }
    if (!loading) {
      loading = new Promise((resolve, reject) => {
        const script = document.createElement('script');
        script.src = 'https://challenges.cloudflare.com/turnstile/v0/api.js?render=explicit';
        script.async = true;
        const timer = window.setTimeout(fail, 15000);
        function fail() {
          window.clearTimeout(timer);
          script.remove();
          reject(new Error('Security check could not load. Please retry or use WhatsApp.'));
        }
        script.addEventListener('error', fail, {once:true});
        script.addEventListener('load', () => {
          if (!window.turnstile || typeof window.turnstile.render !== 'function') {
            fail();
            return;
          }
          window.clearTimeout(timer);
          resolve(window.turnstile);
        }, {once:true});
        document.head.append(script);
      }).catch(error => {
        loading = undefined;
        throw error;
      });
    }
    return loading;
  }
  return async (form, action, anchor) => {
    const api = await getApi();
    const container = document.createElement('div');
    container.className = 'utf-enquiry-security';
    if (anchor && anchor.parentNode) anchor.parentNode.insertBefore(container, anchor);
    else form.append(container);
    let widgetId;
    try {
      return await new Promise((resolve, reject) => {
        const timeout = window.setTimeout(() => fail('Security check timed out. Please retry or use WhatsApp.'), 120000);
        let finished = false;
        function fail(message) {
          if (finished) return;
          finished = true;
          window.clearTimeout(timeout);
          reject(new Error(message));
        }
        try {
          widgetId = api.render(container, {
            sitekey,
            action,
            language: window.utfEnquiryLanguage?.captchaLanguage() || 'auto',
            appearance: 'interaction-only',
            size: action === 'enquiry_chat' || container.clientWidth < 320 ? 'compact' : 'flexible',
            'response-field': false,
            retry: 'never',
            'refresh-expired': 'never',
            callback(token) {
              if (finished) return;
              if (!token) { fail('Security check failed. Please retry.'); return; }
              finished = true;
              window.clearTimeout(timeout);
              resolve(token);
            },
            'error-callback': () => {
              fail('Security check could not complete. Please retry or use WhatsApp.');
              return true;
            },
            'expired-callback': () => fail('Security check expired. Please retry.'),
            'timeout-callback': () => fail('Security check timed out. Please retry.')
          });
        } catch {
          fail('Security check could not start. Please retry or use WhatsApp.');
        }
      });
    } finally {
      try {
        if (widgetId !== undefined) api.remove(widgetId);
      } catch { /* widget already removed */ }
      container.remove();
    }
  };
})();

function enquiryStatus(el,key,message) {
  if (window.utfEnquiryLanguage) window.utfEnquiryLanguage.status(el,key,message);
  else if (el) el.textContent = message;
}
async function enquiryResponseError(response) {
  if ([403, 422, 429, 503].includes(response.status) &&
      (response.headers.get('Content-Type') || '').includes('text/plain')) {
    const message = (await response.text()).trim();
    if (message && message.length <= 300) return new Error(message);
  }
  return new Error('We could not confirm your enquiry. Please retry or contact us on WhatsApp.');
}

(() => {
  const toggle = document.getElementById('menuToggle');
  const nav = document.getElementById('mainNav');
  if (toggle && nav) {
    toggle.addEventListener('click', () => {
      const open = nav.classList.toggle('open');
      toggle.setAttribute('aria-expanded', String(open));
      toggle.setAttribute('aria-label', open ? 'Close menu' : 'Open menu');
    });
    nav.querySelectorAll('a').forEach(a => a.addEventListener('click', () => {
      nav.classList.remove('open');
      toggle.setAttribute('aria-expanded', 'false');
    }));
  }
  document.querySelectorAll('[data-year]').forEach(el => el.textContent = new Date().getFullYear());
  if ('IntersectionObserver' in window) {
    const observer = new IntersectionObserver(entries => entries.forEach(entry => {
      if (entry.isIntersecting) { entry.target.classList.add('visible'); observer.unobserve(entry.target); }
    }), { threshold: .12 });
    document.querySelectorAll('.reveal').forEach(el => observer.observe(el));
  } else document.querySelectorAll('.reveal').forEach(el => el.classList.add('visible'));
  const form = document.getElementById('quoteForm');
  if (form) form.addEventListener('submit', async event => {
    const emailButton = form.querySelector('button[name="channel"][value="email"]');
    if (event.submitter?.value === 'email' || (!event.submitter && emailButton)) {
      event.preventDefault();
      if (!emailButton || emailButton.disabled) return;
      const status = document.getElementById('formStatus');
      emailButton.disabled = true;
      enquiryStatus(status,'checking','Checking your submission…');
      try {
        const token = await verifyEnquiryHuman(form, 'rfq_email', form.querySelector('.rfq-actions') || emailButton);
        if (!form.reportValidity()) {
          enquiryStatus(status,'review','Please review the highlighted fields and try again.');
          return;
        }
        const data = new FormData(form);
        data.set('channel', 'email');
        data.set('enquiry_language', window.utfEnquiryLanguage?.get() || 'en');
        data.set('cf-turnstile-response', token);
        enquiryStatus(status,'sending','Sending your enquiry…');
        const response = await fetch(form.action, {method:'POST', body:data});
        if (!response.ok) throw await enquiryResponseError(response);
        const result = (await response.text()).trim();
        if (result !== 'Your enquiry has been accepted for email delivery.') {
          throw new Error('We could not confirm your enquiry. Please retry or contact us on WhatsApp.');
        }
        enquiryStatus(status,'success',result);
      } catch (error) {
        enquiryStatus(status,'retry',error instanceof Error ? error.message : 'Please retry or use WhatsApp.');
      } finally {
        emailButton.disabled = false;
      }
      return;
    }
    event.preventDefault();
    const fields = new FormData(form);
    const labels = {name:'Name', company:'Company', email:'Work email', country:'Country', part:'Part', material:'Material', 'process[]':'Process', sample_qty:'Sample quantity', production_qty:'Production quantity', destination:'Delivery location', target_date:'Target date', nda:'NDA requested', message:'Requirements'};
    const lines = ['Quotation enquiry for Unicorn Technoflex', 'Website language: ' + (window.utfEnquiryLanguage?.get() || 'en')];
    for (const [key, label] of Object.entries(labels)) {
      const value = fields.getAll(key).join(', ').trim();
      if (value) lines.push(label + ': ' + (key === 'nda' ? 'Yes' : value));
    }
    window.location.assign('https://wa.me/919727201111?text=' + encodeURIComponent(lines.join('\n')));
  });
})();

const groups = Array.from(document.querySelectorAll('.nav-group'));
const desktopNav = window.matchMedia('(min-width: 1201px)');
for (const group of groups) {
  let closeTimer;
  group.addEventListener('pointerenter', event => {
    if (!desktopNav.matches || event.pointerType !== 'mouse') return;
    clearTimeout(closeTimer);
    group.open = true;
  });
  group.addEventListener('pointerleave', event => {
    if (!desktopNav.matches || event.pointerType !== 'mouse') return;
    closeTimer = setTimeout(() => {
      if (!group.matches(':focus-within')) group.open = false;
    }, 150);
  });
  group.addEventListener('focusout', event => {
    if (desktopNav.matches && !group.contains(event.relatedTarget)) group.open = false;
  });
  group.addEventListener('toggle', () => {
    if (group.open) groups.filter(other => other !== group).forEach(other => other.open = false);
  });
}
document.addEventListener('click', event => {
  groups.filter(group => !group.contains(event.target)).forEach(group => group.open = false);
});
document.addEventListener('keydown', event => {
  if (event.key !== 'Escape') return;
  const openGroup = groups.find(group => group.open);
  if (openGroup) {
    openGroup.open = false;
    openGroup.querySelector('summary').focus();
    return;
  }
  if (document.getElementById('searchPanel')?.open) return;
  if (document.getElementById('mainNav').classList.contains('open')) {
    document.getElementById('menuToggle').click();
    document.getElementById('menuToggle').focus();
  }
});

const whatsappWidget = document.querySelector('.whatsapp-widget');
if (whatsappWidget) {
  whatsappWidget.addEventListener('keydown', event => {
    if (event.key === 'Escape') {
      event.stopPropagation();
      whatsappWidget.open = false;
      whatsappWidget.querySelector('summary').focus();
    }
  });
  document.addEventListener('click', event => {
    if (!whatsappWidget.contains(event.target)) whatsappWidget.open = false;
  });
}

(() => {
  const replyForm = document.querySelector('.enquiry-answer');
  if (!replyForm) return;

  const reviewForm = document.querySelector('.enquiry-review');
  const contact = document.querySelector('.enquiry-contact');
  const status = document.querySelector('.enquiry-status');
  const log = document.querySelector('.enquiry-log');
  const input = replyForm.querySelector('input');
  const steps = [
    ['part', 'Which component would you like us to quote?', 'part'],
    ['production_qty', 'What production quantity should we review? An estimated batch size or annual volume is fine.', 'qty'],
    ['material', 'Which material grade does your drawing specify? If it is still under review, enter “To be confirmed”.', 'material']
  ];
  let step = 0;
  replyForm.hidden = false;
  reviewForm.hidden = true;

  function addMessage(message, buyer = false, key = '') {
    const line = document.createElement('p');
    line.textContent = message;
    if (buyer) { line.className = 'buyer-reply'; line.dir = 'auto'; }
    else if (key && window.utfEnquiryLanguage) {
      window.utfEnquiryLanguage.mark(line,key);
      line.textContent = window.utfEnquiryLanguage.t(key);
    }
    log.append(line);
    log.scrollTop = log.scrollHeight;
  }

  replyForm.addEventListener('submit', event => {
    event.preventDefault();
    const answer = input.value.trim();
    if (!answer) return;
    input.value = '';
    addMessage(answer, true);
    if (/^(hi|hello|hey|good morning)[!. ]*$/i.test(answer)) {
      addMessage(steps[step][1], false, steps[step][2]);
      input.focus();
      return;
    }
    const field = document.createElement('input');
    field.type = 'hidden';
    field.name = steps[step][0];
    field.value = answer;
    reviewForm.append(field);
    step++;
    if (step < steps.length) {
      addMessage(steps[step][1], false, steps[step][2]);
      input.focus();
    } else {
      addMessage(contact ? 'Your component brief is ready. Add your name and work email to send these details and this conversation to our team for review.' : 'Your enquiry draft is ready. Open the quotation form to review your details.', false, 'ready');
      replyForm.hidden = true;
      reviewForm.hidden = false;
      if (contact) contact.hidden = false;
      (contact?.elements.namedItem('name') || reviewForm.querySelector('button')).focus();
    }
  });

  contact?.addEventListener('submit', async event => {
    event.preventDefault();
    const button = contact.querySelector('button');
    if (button.disabled) return;
    button.disabled = true;
    enquiryStatus(status,'checking','Checking your submission…');
    try {
      const token = await verifyEnquiryHuman(contact, 'enquiry_chat', button);
      if (!contact.reportValidity()) {
        button.disabled = false;
        enquiryStatus(status,'review','Please review your contact details and try again.');
        return;
      }
      const data = new FormData(contact);
      for (const [key, value] of new FormData(reviewForm)) data.set(key, value);
      data.set('channel', 'chat');
      data.set('enquiry_language', window.utfEnquiryLanguage?.get() || 'en');
      data.set('cf-turnstile-response', token);
      data.set('conversation', Array.from(log.children, line => {
        const speaker = line.classList.contains('buyer-reply') ? 'Buyer' : 'Quotation assistant';
        const content = line.dataset.utfEnquiryKey ? (window.utfEnquiryLanguage?.t(line.dataset.utfEnquiryKey,'en') || line.textContent) : line.textContent;
        return speaker + ': ' + content;
      }).join('\n\n'));
      enquiryStatus(status,'sending','Submitting your enquiry…');
      const response = await fetch(contact.action, { method: 'POST', body: data });
      if (!response.ok) throw await enquiryResponseError(response);
      const result = await response.json();
      if (!result.accepted) throw new Error('Submission unconfirmed');
      contact.hidden = true;
      reviewForm.hidden = true;
      enquiryStatus(status,'success','Thank you. Your enquiry has been accepted for email delivery. Our team can reply to the address you provided.');
    } catch (error) {
      button.disabled = false;
      enquiryStatus(status,'retry',error instanceof Error ? error.message : 'We could not confirm submission. Please retry or contact Kishan on WhatsApp.');
    }
  });

  reviewForm.addEventListener('submit', event => {
    const quote = document.getElementById('quoteForm');
    if (!quote) return;
    event.preventDefault();
    for (const [name, value] of new FormData(reviewForm)) {
      const field = quote.elements.namedItem(name);
      if (field && !field.value) field.value = value;
    }
    whatsappWidget.open = false;
    quote.scrollIntoView();
    quote.elements.namedItem('name').focus();
  });
})();

(() => {
  const gallery = document.querySelector('.product-photo-gallery');
  const preview = document.querySelector('.product-preview');
  if (!gallery || !preview || typeof preview.showModal !== 'function') return;
  const image = preview.querySelector('img');
  gallery.addEventListener('click', event => {
    const link = event.target.closest('a.product-photo-slot');
    if (!link || event.ctrlKey || event.metaKey || event.shiftKey || event.altKey) return;
    event.preventDefault();
    image.alt = link.querySelector('img').alt;
    image.src = link.href;
    preview.querySelector('#preview-caption').textContent = image.alt;
    preview.showModal();
  });
  const expand = preview.querySelector('.preview-expand');
  function setExpanded(expanded) {
    preview.classList.toggle('is-expanded', expanded);
    expand.setAttribute('aria-pressed', String(expanded));
    expand.setAttribute('aria-label', expanded ? 'Reduce photo' : 'Enlarge photo');
  }
  expand.addEventListener('click', () => setExpanded(!preview.classList.contains('is-expanded')));
  preview.addEventListener('close', () => setExpanded(false));
  preview.addEventListener('click', event => {
    if (event.target === preview) preview.close();
  });
  preview.addEventListener('keydown', event => {
    if (event.key === 'Escape') event.stopPropagation();
  });
})();

(() => {
  const panel = document.getElementById('searchPanel');
  if (!panel) return;
  const input = document.getElementById('siteSearch');
  const status = document.getElementById('searchStatus');
  const results = document.getElementById('searchResults');
  const root = panel.dataset.root;
  const suggestions = [
    ['Product catalogue', 'index.php#products', 'Products'],
    ['Manufacturing facilities', 'company/facilities-machinery.php', 'Capacity and machinery'],
    ['Drawing submission guide', 'resources/drawing-submission-guide.php', 'Resources'],
    ['Request a quote', 'request-quote.php', 'Buyer enquiries'],
    ['Contact our team', 'contact.php', 'Email, WhatsApp and directions']
  ];
  const aliases = {
    'request-quote.php': 'rfq quotation pricing price cost enquiry inquiry upload drawing',
    'contact.php': 'phone telephone mobile address location map email whatsapp 9727201111',
    'company/join-us.php': 'jobs recruitment hiring vacancies careers',
    'company/facilities-machinery.php': 'factory capacity mt cnc vmc hmc',
    'quality/certificates-documents.php': 'iso certificates documents reports',
    'processes/machining.php': 'cnc vmc hmc',
    'processes/investment-casting.php': 'lost wax',
    'resources/faq.php': 'faq questions answers moq nda'
  };
  const normalize = text => text.toLowerCase().replace(/&/g, ' and ')
    .replace(/[^a-z0-9]+/g, ' ').trim().replace(/\bmolding\b/g, 'moulding')
    .replace(/\bcam lock\b/g, 'camlock').replace(/\bno bake\b/g, 'nobake');
  let index;
  let loading = false;
  let firstResult;
  function render() {
    firstResult = null;
    const query = normalize(input.value);
    const words = query.split(' ').filter(word => word !== 'and');
    let matches = suggestions;
    status.textContent = 'Popular destinations';
    if (query && !index) {
      status.textContent = loading ? 'Searching the website…' : 'Search is unavailable. Try these links or reopen search.';
    } else if (input.value.trim()) {
      matches = [];
      if (query) {
        for (const item of index) {
          const {title, keywords, text, entry} = item;
          if (!words.every(word => text.includes(word))) continue;
          let score = title === query ? 200 : title.startsWith(query) ? 100 : title.includes(query) ? 75 : 0;
          for (const word of words) {
            if (title.includes(word)) score += 20;
            if (keywords.includes(word)) score += 12;
          }
          if (text.includes(query)) score += 5;
          if (entry[1].startsWith('products/')) score += 3;
          if (entry[1] === 'processes/machining.php' && ['cnc','vmc','hmc'].includes(query)) score += 20;
          matches.push({score, entry});
        }
      }
      matches = matches.sort((a, b) => b.score - a.score).map(match => match.entry);
      status.textContent = matches.length ? matches.length + (matches.length === 1 ? ' result' : ' results')
        : 'No matches. Try a shorter part name or contact our team.';
      if (matches.length) firstResult = matches[0][1];
      else matches = suggestions.slice(-2);
    }
    results.replaceChildren();
    for (const [name, path, section, summary] of matches) {
      const link = document.createElement('a');
      link.href = root + path;
      const title = document.createElement('strong');
      title.textContent = name;
      const detail = document.createElement('small');
      detail.textContent = summary ? section + ' · ' + summary : section;
      link.append(title, detail);
      results.append(link);
    }
    results.scrollTop = 0;
  }
  document.getElementById('searchToggle').addEventListener('click', async () => {
    input.value = '';
    panel.showModal();
    input.focus();
    if (index || loading) return render();
    loading = true;
    render();
    try {
      const response = await fetch(root + 'search-index.php');
      if (!response.ok) throw new Error('Search index unavailable');
      const entries = await response.json();
      index = entries.map(entry => {
        const [name, path, section, summary, body] = entry;
        const keywords = aliases[path] || '';
        return {entry, title: normalize(name), keywords, text: normalize([name, section, summary, keywords, body].join(' '))};
      });
    } catch {
      index = null;
    } finally {
      loading = false;
      render();
    }
  });
  input.addEventListener('input', render);
  input.addEventListener('keydown', event => {
    if (event.key === 'ArrowDown') {
      event.preventDefault();
      results.querySelector('a')?.focus();
    } else if (event.key === 'Enter' && firstResult) {
      event.preventDefault();
      results.querySelector('a')?.click();
    }
  });
  results.addEventListener('click', event => {
    if (!event.target.closest('a')) return;
    panel.close();
    if (document.getElementById('mainNav').classList.contains('open')) {
      document.getElementById('menuToggle').click();
    }
  });
  panel.addEventListener('keydown', event => {
    if (event.key === 'Escape') {
      event.preventDefault();
      panel.close();
    }
    if (!event.target.closest('#searchResults a')) return;
    if (event.key === 'ArrowUp' || event.key === 'ArrowDown') {
      event.preventDefault();
      const link = event.target.closest('a');
      if (event.key === 'ArrowUp') (link.previousElementSibling || input).focus();
      else link.nextElementSibling?.focus();
    }
  });
  panel.addEventListener('click', event => {
    if (event.target === panel && !panel.matches(':hover')) panel.close();
  });
  const questions = document.querySelectorAll('.faq-item');
  questions.forEach((question, i) => question.id = 'question-' + (i + 1));
  function showQuestion() {
    const question = document.getElementById(location.hash.slice(1));
    if (question?.matches('.faq-item')) {
      question.open = true;
      question.scrollIntoView();
    }
  }
  window.addEventListener('hashchange', showQuestion);
  showQuestion();
})();
