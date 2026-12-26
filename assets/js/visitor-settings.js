(() => {
  const cookies = document.querySelector('#site-cookies');
  const language = document.querySelector('#site-language');
  if (!cookies || !language) return;
  const controls = cookies.querySelector('#cookie-choices');
  const details = cookies.querySelector('#cookie-details');
  const social = cookies.querySelector('#social-permission');
  const path = new URL('../../', document.currentScript.src).pathname;
  const pixel = document.currentScript.dataset.pixel;
  const ads = cookies.querySelector('#ads-permission');
  const preview = document.querySelector('#local-pixel-preview');
  const key = preview ? 'ut_cookie_preview_v1' : pixel ? 'ut_cookie_choice_ads_v1' : 'ut_cookie_choice';
  let pixelStarted = false;
  function applyAds(enabled) {
    if (preview) {
      preview.textContent = enabled ? 'Local test: PageView enabled (simulated).' : 'Local test: advertising disabled.';
      return;
    }
    if (!pixel) return;
    if (!enabled) {
      if (pixelStarted) window.fbq('consent', 'revoke');
      return;
    }
    if (pixelStarted) {
      window.fbq('consent', 'grant');
      return;
    }
    function fbq() {
      if (fbq.callMethod) fbq.callMethod.apply(fbq, arguments);
      else fbq.queue.push(arguments);
    }
    fbq.queue = [];
    fbq.push = fbq;
    fbq.loaded = true;
    fbq.version = '2.0';
    window.fbq = window._fbq = fbq;
    pixelStarted = true;
    fbq('consent', 'grant');
    fbq('set', 'autoConfig', false, pixel);
    fbq('init', pixel);
    fbq('track', 'PageView');
    const script = document.createElement('script');
    script.async = true;
    script.src = 'https://connect.facebook.net/en_US/fbevents.js';
    document.head.append(script);
  }
  function cookieChoice() {
    const value = document.cookie.split('; ').find(item => item.startsWith(key + '='));
    return value ? value.slice(key.length + 1) : '';
  }
  function applySocial(enabled) {
    document.querySelectorAll('[data-social-src]').forEach(frame => {
      frame.hidden = !enabled;
      if (enabled && !frame.hasAttribute('src')) frame.src = frame.dataset.socialSrc;
      if (!enabled) frame.removeAttribute('src');
    });
    const placeholder = document.querySelector('#social-placeholder');
    if (placeholder) placeholder.hidden = enabled;
  }
  function showPreferences(manage) {
    controls.hidden = manage;
    details.hidden = !manage;
    social.checked = ['all', 'social'].includes(cookieChoice());
    if (ads) ads.checked = ['all', 'ads'].includes(cookieChoice());
    if (!cookies.open) cookies.showModal();
  }
  function save(choice) {
    document.cookie = key + '=' + choice + '; Path=' + path + '; Max-Age=15552000; SameSite=Lax' + (location.protocol === 'https:' ? '; Secure' : '');
    applySocial(['all', 'social'].includes(choice));
    applyAds(['all', 'ads'].includes(choice));
    cookies.close();
  }
  document.querySelectorAll('[data-cookie-settings]').forEach(button => {
    button.addEventListener('click', () => showPreferences(true));
  });
  controls.querySelectorAll('[data-choice]').forEach(button => {
    button.addEventListener('click', () => save(button.dataset.choice));
  });
  controls.querySelector('[data-manage]').onclick = () => {
    showPreferences(true);
    social.focus();
  };
  details.querySelector('[data-save]').onclick = () => {
    if (!ads) return save(social.checked ? 'all' : 'necessary');
    if (social.checked && ads.checked) return save('all');
    save(social.checked ? 'social' : ads.checked ? 'ads' : 'necessary');
  };
  applySocial(['all', 'social'].includes(cookieChoice()));
  applyAds(['all', 'ads'].includes(cookieChoice()));
  if (!['all', 'necessary', 'social', 'ads'].includes(cookieChoice())) showPreferences(false);

  const options = {
    en: 'English', hi: 'हिन्दी', gu: 'ગુજરાતી', ar: 'العربية', bn: 'বাংলা',
    'zh-CN': '简体中文', 'zh-TW': '繁體中文', da: 'Dansk', nl: 'Nederlands',
    fr: 'Français', de: 'Deutsch', id: 'Bahasa Indonesia', it: 'Italiano',
    ja: '日本語', ko: '한국어', mr: 'मराठी', pl: 'Polski', pt: 'Português',
    ru: 'Русский', es: 'Español', sv: 'Svenska', ta: 'தமிழ்', tr: 'Türkçe'
  };
  const status = language.querySelector('#translation-status');
  const sessionKey = 'ut_language:' + path;
  function remember(code) {
    try { sessionStorage.setItem(sessionKey, code); } catch {}
  }
  let widgetReady;
  function loadTranslator() {
    if (widgetReady) return widgetReady;
    widgetReady = new Promise((resolve, reject) => {
      const script = document.createElement('script');
      let poll;
      function stop() {
        clearInterval(poll);
        clearTimeout(timeout);
      }
      function failed() { stop(); reject(new Error('Translation unavailable')); }
      const timeout = setTimeout(failed, 12000);
      window.utTranslationReady = () => {
        try {
          new google.translate.TranslateElement({
            pageLanguage: 'en', includedLanguages: Object.keys(options).filter(code => code !== 'en').join(','), autoDisplay: false
          }, 'site-translate');
          poll = setInterval(() => {
            const select = document.querySelector('#site-translate select');
            if (select && select.options.length > 1) { stop(); resolve(select); }
          }, 100);
        } catch { failed(); }
      };
      script.onerror = failed;
      script.src = 'https://translate.google.com/translate_a/element.js?cb=utTranslationReady';
      document.head.append(script);
    });
    return widgetReady;
  }
  let requested = 'en';
  async function choose(code) {
    requested = code;
    window.utfEnquiryLanguage?.set(code);
    remember(code);
    if (code === 'en') {
      remember('en');
      for (const scope of new Set([path, '/'])) {
        for (const domain of ['', '; Domain=' + location.hostname, '; Domain=.' + location.hostname.replace(/^www\./, '')]) {
          document.cookie = 'googtrans=; Max-Age=0; Path=' + scope + domain;
        }
      }
      location.reload();
      return;
    }
    document.documentElement.classList.add('ut-translation-active');
    status.textContent = 'Loading translation…';
    try {
      const select = await loadTranslator();
      if (code !== requested) return;
      select.value = code;
      if (select.value !== code) throw new Error('Language unavailable');
      select.dispatchEvent(new Event('change', { bubbles: true }));
      remember(code);
      document.querySelector('[data-open-language]').lastChild.textContent = ' ' + options[code];
      status.textContent = '';
      if (language.open) language.close();
    } catch {
      status.textContent = 'Google translation is unavailable. Refresh the page to retry, or use your browser’s Translate option.';
    }
  }
  const list = language.querySelector('#language-options');
  Object.entries(options).forEach(([code, label]) => {
    const button = document.createElement('button');
    button.type = 'button';
    button.lang = code;
    button.textContent = label;
    button.onclick = () => choose(code);
    list.append(button);
  });
  document.querySelector('[data-open-language]').onclick = () => language.showModal();
  let saved;
  try { saved = sessionStorage.getItem(sessionKey); } catch {}
  if (saved && saved !== 'en' && Object.hasOwn(options, saved)) choose(saved);
})();
