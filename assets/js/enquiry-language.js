// Local enquiry translations; never translate or overwrite buyer input.
(() => {
  const script = document.currentScript;
  const path = new URL('../../', script.src).pathname;
  const keys = ["chat","title","part","qty","material","ready","reply","replyButton","name","email","send","open","whatsapp","checking","sending","success","retry","review","consent"];
  const rows = {
  "en": "Enquiry chat|Quotation assistant|Which component would you like us to quote? Enter a part name or drawing number.|What quantity do you need? An estimated batch or annual volume is fine.|Which material grade is required? Enter TBD if not confirmed.|Your enquiry is ready. Enter your name and work email below.|Your reply|Reply|Your name|Work email|Send enquiry to Unicorn Technoflex|Open quotation form|Talk to Kishan on WhatsApp ↗|Checking your submission…|Sending your enquiry…|Thank you. Your enquiry has been accepted for email delivery.|We couldn't complete the submission. Please retry or contact us on WhatsApp.|Please check the required fields, quantities and delivery date.|Allow Google Cloud to translate non-confidential enquiry text into English. Do not include personal or confidential information in that text. Attachments and contact fields are not sent for translation.",
  "de": "Anfrage-Chat|Anfrageassistent|Für welches Bauteil benötigen Sie ein Angebot? Geben Sie den Namen oder die Zeichnungsnummer ein.|Welche Menge benötigen Sie? Eine geschätzte Losgröße oder Jahresmenge genügt.|Welche Werkstoffgüte wird benötigt? Falls unklar, geben Sie TBD ein.|Ihre Anfrage ist fertig. Geben Sie unten Ihren Namen und Ihre geschäftliche E-Mail-Adresse ein.|Ihre Antwort|Antworten|Ihr Name|Geschäftliche E-Mail|Anfrage an Unicorn Technoflex senden|Anfrageformular öffnen|Kishan auf WhatsApp kontaktieren ↗|Ihre Anfrage wird geprüft…|Ihre Anfrage wird gesendet…|Vielen Dank. Ihre Anfrage wurde zum E-Mail-Versand angenommen.|Die Anfrage konnte nicht abgeschlossen werden. Bitte erneut versuchen oder WhatsApp nutzen.|Bitte prüfen Sie Pflichtfelder, Mengen und Lieferdatum.|Erlauben Sie Google Cloud, nicht vertraulichen Anfragetext ins Englische zu übersetzen. Geben Sie dort keine persönlichen oder vertraulichen Daten ein. Anhänge und Kontaktfelder werden nicht übersetzt.",
  "fr": "Chat de demande|Assistant de devis|Pour quelle pièce souhaitez-vous un devis ? Indiquez son nom ou le numéro du plan.|Quelle quantité souhaitez-vous ? Une estimation par lot ou par an suffit.|Quelle nuance de matériau faut-il ? Indiquez TBD si elle reste à confirmer.|Votre demande est prête. Saisissez votre nom et votre e-mail professionnel ci-dessous.|Votre réponse|Répondre|Votre nom|E-mail professionnel|Envoyer à Unicorn Technoflex|Ouvrir le formulaire de devis|Contacter Kishan sur WhatsApp ↗|Vérification de votre demande…|Envoi de votre demande…|Merci. Votre demande a été acceptée pour envoi par e-mail.|L'envoi n'a pas abouti. Réessayez ou contactez-nous sur WhatsApp.|Vérifiez les champs obligatoires, les quantités et la date de livraison.|Autoriser Google Cloud à traduire en anglais le texte non confidentiel de la demande. N'y incluez aucune donnée personnelle ou confidentielle. Les pièces jointes et coordonnées ne sont pas transmises pour traduction.",
  "es": "Chat de consultas|Asistente de cotizaciones|¿Para qué componente necesita una cotización? Indique el nombre o número de plano.|¿Qué cantidad necesita? Basta una estimación por lote o anual.|¿Qué calidad de material necesita? Escriba TBD si aún no se ha confirmado.|Su consulta está lista. Introduzca su nombre y correo profesional abajo.|Su respuesta|Responder|Su nombre|Correo profesional|Enviar consulta a Unicorn Technoflex|Abrir formulario de cotización|Contactar a Kishan por WhatsApp ↗|Verificando su consulta…|Enviando su consulta…|Gracias. Su consulta ha sido aceptada para envío por correo electrónico.|No se pudo completar el envío. Inténtelo de nuevo o contáctenos por WhatsApp.|Revise los campos obligatorios, las cantidades y la fecha de entrega.|Permitir a Google Cloud traducir al inglés el texto no confidencial. No incluya datos personales ni confidenciales en ese texto. No se envían archivos adjuntos ni campos de contacto para traducir.",
  "it": "Chat richieste|Assistente preventivi|Per quale componente desidera un preventivo? Indichi il nome o il numero del disegno.|Quale quantità serve? Va bene una stima per lotto o annuale.|Quale grado di materiale serve? Scriva TBD se non è confermato.|La richiesta è pronta. Inserisca nome ed e-mail di lavoro qui sotto.|La sua risposta|Rispondi|Nome|E-mail di lavoro|Invia richiesta a Unicorn Technoflex|Apri il modulo di preventivo|Contatta Kishan su WhatsApp ↗|Verifica della richiesta…|Invio della richiesta…|Grazie. La richiesta è stata accettata per l'invio via e-mail.|Invio non riuscito. Riprovi o ci contatti su WhatsApp.|Controlli campi obbligatori, quantità e data di consegna.|Consenti a Google Cloud di tradurre in inglese il testo non riservato. Non includere dati personali o riservati. Allegati e campi di contatto non vengono inviati per la traduzione.",
  "nl": "Aanvraagchat|Offerte-assistent|Voor welk onderdeel wilt u een offerte? Geef de naam of het tekeningnummer op.|Welke hoeveelheid heeft u nodig? Een geschatte batch of jaarhoeveelheid is voldoende.|Welke materiaalkwaliteit is nodig? Vul TBD in als dit nog niet vaststaat.|Uw aanvraag is klaar. Vul hieronder uw naam en zakelijke e-mail in.|Uw antwoord|Antwoorden|Uw naam|Zakelijke e-mail|Stuur aanvraag naar Unicorn Technoflex|Offerteformulier openen|Neem contact op met Kishan via WhatsApp ↗|Uw aanvraag wordt gecontroleerd…|Uw aanvraag wordt verzonden…|Bedankt. Uw aanvraag is geaccepteerd voor verzending per e-mail.|Verzending is niet gelukt. Probeer opnieuw of gebruik WhatsApp.|Controleer verplichte velden, aantallen en leverdatum.|Sta Google Cloud toe om niet-vertrouwelijke aanvraagtekst naar het Engels te vertalen. Vermeld daarin geen persoonlijke of vertrouwelijke informatie. Bijlagen en contactvelden worden niet meegestuurd voor vertaling.",
  "da": "Forespørgselschat|Tilbudsassistent|Hvilken komponent ønsker du et tilbud på? Angiv delnavn eller tegningsnummer.|Hvilken mængde har du brug for? Et skøn pr. parti eller år er fint.|Hvilken materialekvalitet kræves? Skriv TBD hvis det ikke er afklaret.|Din forespørgsel er klar. Indtast dit navn og din arbejdsmail nedenfor.|Dit svar|Svar|Dit navn|Arbejdsmail|Send forespørgsel til Unicorn Technoflex|Åbn tilbudsformular|Kontakt Kishan på WhatsApp ↗|Kontrollerer din forespørgsel…|Sender din forespørgsel…|Tak. Din forespørgsel er accepteret til e-mailafsendelse.|Afsendelsen mislykkedes. Prøv igen eller kontakt os på WhatsApp.|Kontrollér obligatoriske felter, mængder og leveringsdato.|Tillad Google Cloud at oversætte ikke-fortrolig tekst til engelsk. Undlad personlige eller fortrolige oplysninger. Bilag og kontaktfelter sendes ikke til oversættelse.",
  "sv": "Förfrågningschatt|Offertassistent|Vilken komponent vill du ha en offert på? Ange delnamn eller ritningsnummer.|Vilken mängd behöver du? En uppskattad sats eller årsvolym räcker.|Vilken materialkvalitet krävs? Skriv TBD om det inte är klart.|Din förfrågan är klar. Ange namn och arbetsmejl nedan.|Ditt svar|Svara|Ditt namn|Arbetsmejl|Skicka förfrågan till Unicorn Technoflex|Öppna offertformuläret|Kontakta Kishan på WhatsApp ↗|Kontrollerar din förfrågan…|Skickar din förfrågan…|Tack. Din förfrågan har accepterats för e-postleverans.|Det gick inte att skicka. Försök igen eller använd WhatsApp.|Kontrollera obligatoriska fält, mängder och leveransdatum.|Tillåt Google Cloud att översätta icke-konfidentiell text till engelska. Inkludera inga personliga eller konfidentiella uppgifter. Bilagor och kontaktfält skickas inte för översättning.",
  "pl": "Czat zapytań|Asystent ofert|Dla jakiego komponentu potrzebujesz wyceny? Podaj nazwę części lub numer rysunku.|Jakiej ilości potrzebujesz? Wystarczy szacunkowa wielkość partii lub roczna.|Jaki gatunek materiału jest wymagany? Wpisz TBD, jeśli nie został potwierdzony.|Zapytanie jest gotowe. Wpisz poniżej imię i służbowy e-mail.|Twoja odpowiedź|Odpowiedz|Imię i nazwisko|Służbowy e-mail|Wyślij zapytanie do Unicorn Technoflex|Otwórz formularz wyceny|Skontaktuj się z Kishanem przez WhatsApp ↗|Weryfikacja zapytania…|Wysyłanie zapytania…|Dziękujemy. Zapytanie zostało przyjęte do wysłania e-mailem.|Nie udało się wysłać zapytania. Spróbuj ponownie lub użyj WhatsApp.|Sprawdź wymagane pola, ilości i termin dostawy.|Zezwól Google Cloud na tłumaczenie niepoufnego tekstu na angielski. Nie wpisuj w nim danych osobowych ani poufnych. Załączniki i pola kontaktowe nie są wysyłane do tłumaczenia.",
  "pt": "Chat de consultas|Assistente de orçamentos|Para qual componente precisa de orçamento? Indique o nome ou número do desenho.|Que quantidade necessita? Uma estimativa por lote ou anual é suficiente.|Qual é o grau do material? Escreva TBD se ainda não estiver confirmado.|A consulta está pronta. Introduza abaixo o nome e o e-mail profissional.|A sua resposta|Responder|Nome|E-mail profissional|Enviar consulta à Unicorn Technoflex|Abrir formulário de orçamento|Contactar Kishan pelo WhatsApp ↗|A verificar a consulta…|A enviar a consulta…|Obrigado. A consulta foi aceite para envio por e-mail.|Não foi possível concluir o envio. Tente novamente ou use o WhatsApp.|Verifique os campos obrigatórios, quantidades e data de entrega.|Permitir ao Google Cloud traduzir texto não confidencial para inglês. Não inclua dados pessoais ou confidenciais nesse texto. Anexos e campos de contacto não são enviados para tradução.",
  "ru": "Чат запросов|Помощник по расчёту цены|Для какой детали нужна цена? Укажите название или номер чертежа.|Какое количество необходимо? Подойдёт примерный объём партии или годовой объём.|Какая марка материала нужна? Если неизвестно, напишите TBD.|Запрос готов. Введите имя и рабочую почту ниже.|Ваш ответ|Ответить|Ваше имя|Рабочая почта|Отправить запрос в Unicorn Technoflex|Открыть форму запроса цены|Связаться с Кишаном в WhatsApp ↗|Проверка запроса…|Отправка запроса…|Спасибо. Ваш запрос принят для отправки по электронной почте.|Не удалось завершить отправку. Повторите попытку или используйте WhatsApp.|Проверьте обязательные поля, количество и дату доставки.|Разрешить Google Cloud переводить неконфиденциальный текст запроса на английский. Не указывайте в нём личные или конфиденциальные сведения. Вложения и контактные поля не передаются для перевода.",
  "tr": "Talep sohbeti|Teklif asistanı|Hangi parça için teklif istiyorsunuz? Parça adını veya çizim numarasını yazın.|Hangi miktara ihtiyacınız var? Tahmini parti veya yıllık miktar yeterlidir.|Hangi malzeme kalitesi gerekli? Henüz belli değilse TBD yazın.|Talebiniz hazır. Aşağıya adınızı ve iş e-postanızı girin.|Yanıtınız|Yanıtla|Adınız|İş e-postası|Unicorn Technoflex'e talep gönder|Teklif formunu aç|WhatsApp üzerinden Kishan ile iletişime geçin ↗|Talebiniz kontrol ediliyor…|Talebiniz gönderiliyor…|Teşekkürler. Talebiniz e-posta ile gönderilmek üzere kabul edildi.|Gönderim tamamlanamadı. Tekrar deneyin veya WhatsApp kullanın.|Zorunlu alanları, miktarı ve teslimat tarihini kontrol edin.|Google Cloud'un gizli olmayan talep metnini İngilizceye çevirmesine izin verin. Kişisel veya gizli bilgi eklemeyin. Ekler ve iletişim alanları çeviri için gönderilmez.",
  "ar": "دردشة الاستفسار|مساعد عروض الأسعار|ما القطعة التي تريد عرض سعر لها؟ أدخل اسم القطعة أو رقم الرسم.|ما الكمية المطلوبة؟ يكفي تقدير حجم الدفعة أو الكمية السنوية.|ما درجة المادة المطلوبة؟ اكتب TBD إذا لم تُحدد بعد.|استفسارك جاهز. أدخل اسمك وبريدك المهني أدناه.|ردك|رد|اسمك|البريد المهني|إرسال الاستفسار إلى Unicorn Technoflex|فتح نموذج عرض السعر|تواصل مع Kishan عبر واتساب ↗|جارٍ التحقق من الاستفسار…|جارٍ إرسال الاستفسار…|شكراً. تم قبول استفسارك للإرسال بالبريد الإلكتروني.|تعذر إكمال الإرسال. حاول مرة أخرى أو تواصل عبر واتساب.|تحقق من الحقول المطلوبة والكميات وتاريخ التسليم.|اسمح لخدمة Google Cloud بترجمة نص الاستفسار غير السري إلى الإنجليزية. لا تضع فيه معلومات شخصية أو سرية. لا تُرسل المرفقات وحقول الاتصال للترجمة.",
  "hi": "पूछताछ चैट|कोटेशन सहायक|किस पार्ट का कोटेशन चाहिए? पार्ट का नाम या ड्रॉइंग नंबर लिखें।|कितनी मात्रा चाहिए? अनुमानित बैच या सालाना मात्रा भी ठीक है।|कौन-सा मटेरियल ग्रेड चाहिए? तय न हो तो TBD लिखें।|आपकी पूछताछ तैयार है। नीचे अपना नाम और कार्य ईमेल लिखें।|आपका जवाब|जवाब दें|आपका नाम|कार्य ईमेल|Unicorn Technoflex को पूछताछ भेजें|कोटेशन फॉर्म खोलें|Kishan से WhatsApp पर संपर्क करें ↗|आपकी पूछताछ की जाँच हो रही है…|पूछताछ भेजी जा रही है…|धन्यवाद। आपकी पूछताछ ईमेल भेजने के लिए स्वीकार हो गई है।|पूछताछ नहीं भेजी जा सकी। फिर प्रयास करें या WhatsApp पर संपर्क करें।|ज़रूरी फ़ील्ड, मात्रा और डिलीवरी तारीख जाँचें।|Google Cloud को गैर-गोपनीय पूछताछ का अंग्रेज़ी अनुवाद करने दें। इस टेक्स्ट में निजी या गोपनीय जानकारी न दें। अटैचमेंट और संपर्क विवरण अनुवाद के लिए नहीं भेजे जाते।",
  "gu": "પૂછપરછ ચેટ|કોટેશન સહાયક|કયા પાર્ટનું કોટેશન જોઈએ છે? પાર્ટનું નામ અથવા ડ્રોઇંગ નંબર લખો.|કેટલો જથ્થો જોઈએ છે? અંદાજિત બેચ અથવા વાર્ષિક જથ્થો ચાલશે.|કયો મટેરિયલ ગ્રેડ જોઈએ છે? નક્કી ન હોય તો TBD લખો.|તમારી પૂછપરછ તૈયાર છે. નીચે નામ અને કામનો ઈમેલ લખો.|તમારો જવાબ|જવાબ આપો|તમારું નામ|કામનો ઈમેલ|Unicorn Technoflex ને પૂછપરછ મોકલો|કોટેશન ફોર્મ ખોલો|Kishan સાથે WhatsApp પર સંપર્ક કરો ↗|પૂછપરછની ચકાસણી થાય છે…|પૂછપરછ મોકલાય છે…|આભાર. તમારી પૂછપરછ ઈમેલથી મોકલવા માટે સ્વીકારાઈ છે.|મોકલી શકાયું નથી. ફરી પ્રયાસ કરો અથવા WhatsApp વાપરો.|જરૂરી વિગતો, જથ્થો અને ડિલિવરી તારીખ તપાસો.|Google Cloud ને બિનગોપનીય લખાણનો અંગ્રેજીમાં અનુવાદ કરવા દો. તેમાં વ્યક્તિગત કે ગોપનીય માહિતી ન લખો. જોડાણો અને સંપર્કની વિગતો અનુવાદ માટે મોકલાતાં નથી.",
  "bn": "অনুসন্ধান চ্যাট|কোটেশন সহকারী|কোন যন্ত্রাংশের কোটেশন চান? নাম বা ড্রয়িং নম্বর লিখুন।|কত পরিমাণ প্রয়োজন? আনুমানিক ব্যাচ বা বার্ষিক পরিমাণ চলবে।|কোন উপাদানের গ্রেড প্রয়োজন? নিশ্চিত না হলে TBD লিখুন।|আপনার অনুসন্ধান প্রস্তুত। নিচে নাম ও অফিসের ইমেল লিখুন।|আপনার উত্তর|উত্তর দিন|আপনার নাম|অফিসের ইমেল|Unicorn Technoflex-এ অনুসন্ধান পাঠান|কোটেশন ফর্ম খুলুন|WhatsApp-এ Kishan-এর সাথে যোগাযোগ করুন ↗|অনুসন্ধান যাচাই করা হচ্ছে…|অনুসন্ধান পাঠানো হচ্ছে…|ধন্যবাদ। আপনার অনুসন্ধান ইমেলে পাঠানোর জন্য গৃহীত হয়েছে।|পাঠানো যায়নি। আবার চেষ্টা করুন বা WhatsApp ব্যবহার করুন।|প্রয়োজনীয় ক্ষেত্র, পরিমাণ ও সরবরাহের তারিখ যাচাই করুন।|Google Cloud-কে অগোপনীয় লেখা ইংরেজিতে অনুবাদ করার অনুমতি দিন। এই লেখায় ব্যক্তিগত বা গোপন তথ্য দেবেন না। সংযুক্তি ও যোগাযোগের ক্ষেত্র অনুবাদের জন্য পাঠানো হয় না।",
  "mr": "चौकशी चॅट|कोटेशन सहाय्यक|कोणत्या भागाचे कोटेशन हवे आहे? भागाचे नाव किंवा ड्रॉइंग क्रमांक लिहा.|किती प्रमाण हवे आहे? अंदाजे बॅच किंवा वार्षिक प्रमाण चालेल.|कोणता मटेरियल ग्रेड आवश्यक आहे? निश्चित नसल्यास TBD लिहा.|तुमची चौकशी तयार आहे. खाली नाव आणि कामाचा ईमेल लिहा.|तुमचे उत्तर|उत्तर द्या|तुमचे नाव|कामाचा ईमेल|Unicorn Technoflex कडे चौकशी पाठवा|कोटेशन फॉर्म उघडा|Kishan शी WhatsApp वर संपर्क साधा ↗|चौकशी तपासली जात आहे…|चौकशी पाठवली जात आहे…|धन्यवाद. तुमची चौकशी ईमेलने पाठवण्यासाठी स्वीकारली आहे.|पाठवता आले नाही. पुन्हा प्रयत्न करा किंवा WhatsApp वापरा.|आवश्यक फील्ड, प्रमाण आणि डिलिव्हरी तारीख तपासा.|Google Cloud ला गोपनीय नसलेला मजकूर इंग्रजीत भाषांतरित करू द्या. त्यात वैयक्तिक किंवा गोपनीय माहिती लिहू नका. जोडपत्रे आणि संपर्क फील्ड भाषांतरासाठी पाठवले जात नाहीत.",
  "ta": "விசாரணை அரட்டை|விலைப்புள்ளி உதவியாளர்|எந்தப் பாகத்திற்கு விலைப்புள்ளி வேண்டும்? பெயர் அல்லது வரைபட எண்ணை உள்ளிடவும்.|எவ்வளவு அளவு தேவை? தோராயமான தொகுதி அல்லது வருடாந்த அளவு போதும்.|எந்தப் பொருள் தரம் தேவை? உறுதியாகவில்லை என்றால் TBD என எழுதவும்.|உங்கள் விசாரணை தயாராக உள்ளது. கீழே பெயர் மற்றும் பணி மின்னஞ்சலை உள்ளிடவும்.|உங்கள் பதில்|பதிலளி|உங்கள் பெயர்|பணி மின்னஞ்சல்|Unicorn Technoflex க்கு விசாரணை அனுப்பு|விலைப்புள்ளி படிவத்தைத் திற|WhatsApp மூலம் Kishan ஐ தொடர்புகொள்ளவும் ↗|உங்கள் விசாரணை சரிபார்க்கப்படுகிறது…|விசாரணை அனுப்பப்படுகிறது…|நன்றி. உங்கள் விசாரணை மின்னஞ்சல் அனுப்புதலுக்கு ஏற்கப்பட்டது.|அனுப்ப முடியவில்லை. மீண்டும் முயற்சிக்கவும் அல்லது WhatsApp பயன்படுத்தவும்.|தேவையான புலங்கள், அளவுகள் மற்றும் விநியோகத் தேதியைச் சரிபார்க்கவும்.|ரகசியமல்லாத உரையை ஆங்கிலத்தில் மொழிபெயர்க்க Google Cloud ஐ அனுமதிக்கவும். தனிப்பட்ட அல்லது ரகசியத் தகவல்களை அதில் சேர்க்க வேண்டாம். இணைப்புகள் மற்றும் தொடர்புப் புலங்கள் அனுப்பப்படாது.",
  "id": "Obrolan permintaan|Asisten penawaran|Komponen apa yang ingin Anda minta penawarannya? Masukkan nama atau nomor gambar.|Berapa jumlah yang dibutuhkan? Perkiraan jumlah per batch atau per tahun cukup.|Grade material apa yang dibutuhkan? Tulis TBD jika belum pasti.|Permintaan Anda siap. Masukkan nama dan email kerja di bawah.|Jawaban Anda|Balas|Nama Anda|Email kerja|Kirim permintaan ke Unicorn Technoflex|Buka formulir penawaran|Hubungi Kishan melalui WhatsApp ↗|Memeriksa permintaan Anda…|Mengirim permintaan Anda…|Terima kasih. Permintaan Anda telah diterima untuk dikirim melalui email.|Pengiriman gagal. Coba lagi atau hubungi kami via WhatsApp.|Periksa kolom wajib, jumlah, dan tanggal pengiriman.|Izinkan Google Cloud menerjemahkan teks permintaan yang tidak rahasia ke bahasa Inggris. Jangan masukkan informasi pribadi atau rahasia. Lampiran dan kolom kontak tidak dikirim untuk penerjemahan.",
  "ja": "お問い合わせチャット|見積もりアシスタント|どの部品のお見積もりをご希望ですか？部品名または図面番号を入力してください。|必要な数量はどのくらいですか？予定ロット数や年間数量でも構いません。|必要な材質のグレードは何ですか？未確定の場合はTBDと入力してください。|お問い合わせの準備ができました。お名前と勤務先のメールアドレスを入力してください。|ご回答|回答する|お名前|勤務先メール|Unicorn Technoflexに問い合わせを送信|見積もりフォームを開く|WhatsAppでKishanに連絡 ↗|お問い合わせを確認しています…|お問い合わせを送信しています…|ありがとうございます。お問い合わせはメール送信のため受理されました。|送信できませんでした。再試行するかWhatsAppでご連絡ください。|必須項目、数量、納期を確認してください。|機密でない問い合わせ文の英訳をGoogle Cloudに許可します。個人情報や機密情報は入力しないでください。添付ファイルや連絡先欄は翻訳用に送信されません。",
  "ko": "문의 채팅|견적 도우미|어떤 부품의 견적이 필요하신가요? 부품명 또는 도면 번호를 입력하세요.|필요한 수량은 얼마인가요? 예상 배치 또는 연간 수량도 가능합니다.|필요한 소재 등급은 무엇인가요? 미정이면 TBD를 입력하세요.|문의가 준비되었습니다. 아래에 이름과 업무용 이메일을 입력하세요.|답변|답변하기|이름|업무용 이메일|Unicorn Technoflex에 문의 보내기|견적 양식 열기|WhatsApp으로 Kishan에게 연락 ↗|문의를 확인하는 중…|문의를 보내는 중…|감사합니다. 문의가 이메일 발송을 위해 접수되었습니다.|전송하지 못했습니다. 다시 시도하거나 WhatsApp을 이용하세요.|필수 항목, 수량 및 납기일을 확인하세요.|Google Cloud가 기밀이 아닌 문의 텍스트를 영어로 번역하도록 허용합니다. 개인 또는 기밀 정보를 입력하지 마세요. 첨부 파일과 연락처 필드는 번역으로 전송되지 않습니다.",
  "zh-CN": "询价聊天|报价助手|您希望给哪个零件报价？请输入零件名称或图纸编号。|您需要多少数量？预计批量或年用量均可。|需要什么材料牌号？尚未确定请填写 TBD。|您的询价已准备好。请在下方填写姓名和工作邮箱。|您的回复|回复|您的姓名|工作邮箱|向 Unicorn Technoflex 发送询价|打开报价表单|通过 WhatsApp 联系 Kishan ↗|正在验证询价…|正在发送询价…|谢谢。您的询价已被接受用于电子邮件发送。|未能完成发送。请重试或使用 WhatsApp 联系我们。|请检查必填字段、数量和交货日期。|允许 Google Cloud 将非机密询价文字翻译成英文。请勿在该文字中包含个人或机密信息。附件和联系信息字段不会发送用于翻译。",
  "zh-TW": "詢價聊天|報價助理|您希望哪個零件報價？請輸入零件名稱或圖紙編號。|您需要多少數量？預估批量或年用量均可。|需要什麼材料牌號？尚未確定請填寫 TBD。|您的詢價已準備好。請在下方填寫姓名及工作電子郵件。|您的回覆|回覆|您的姓名|工作電子郵件|向 Unicorn Technoflex 發送詢價|開啟報價表單|透過 WhatsApp 聯絡 Kishan ↗|正在驗證詢價…|正在發送詢價…|謝謝。您的詢價已被接受用於電子郵件寄送。|無法完成寄送。請重試或使用 WhatsApp 聯絡我們。|請檢查必填欄位、數量及交貨日期。|允許 Google Cloud 將非機密詢價文字翻譯成英文。請勿在該文字中包含個人或機密資訊。附件及聯絡資料欄位不會傳送用於翻譯。"
};
  const dictionary = Object.fromEntries(Object.entries(rows).map(([code,row]) =>
    [code,Object.fromEntries(row.split('|').map((value,i)=>[keys[i],value]))]));
  const cookie = document.cookie.match(/(?:^|;\s*)googtrans=([^;]+)/);
  let selected = 'en';
  try {
    const saved = sessionStorage.getItem('ut_language:' + path);
    const code = saved || (cookie ? decodeURIComponent(cookie[1]).split('/').pop() : 'en');
    if (Object.hasOwn(dictionary,code)) selected = code;
  } catch {}
  const t = (key, code = selected) => dictionary[code]?.[key] || dictionary.en[key] || '';
  const widget = document.querySelector('.whatsapp-widget');
  function mark(el,key) {
    if (!el) return;
    el.dataset.utfEnquiryKey = key;
    el.classList.add('notranslate');
    el.setAttribute('translate','no');
  }
  function status(el,key,english) {
    if (!el) return;
    mark(el,key);
    el.dataset.utfEnquiryEnglish = english || '';
    el.textContent = selected === 'en' && english ? english : t(key);
  }
  const labelNodes = [];
  if (widget) {
    const panel = widget.querySelector('.whatsapp-panel');
    for (const [selector,key] of [
      ['summary','chat'], ['.enquiry-log p','part'], ['.enquiry-answer label','reply'],
      ['.enquiry-answer button','replyButton'], ['.enquiry-contact button','send'],
      ['.enquiry-review button','open'], ['.whatsapp-panel > a','whatsapp']
    ]) mark(widget.querySelector(selector),key);
    for (const key of ['name','email']) {
      const label = widget.querySelector('.enquiry-contact input[name="'+key+'"]')?.parentElement;
      if (label?.firstChild?.nodeType === Node.TEXT_NODE) labelNodes.push([label.firstChild,key]);
    }
  }
  if (script.dataset.translationEnabled === '1') {
    for (const [form,anchor] of [
      [document.querySelector('#quoteForm'),document.querySelector('#quoteForm .rfq-actions')],
      [widget?.querySelector('.enquiry-contact'),widget?.querySelector('.enquiry-contact button')]
    ]) {
      if (!form || !anchor) continue;
      const label = document.createElement('label');
      label.className = 'notranslate';
      label.setAttribute('translate','no');
      label.style.cssText = 'display:flex;align-items:flex-start;gap:8px;margin:10px 0;font-size:13px;line-height:1.4';
      const checkbox = document.createElement('input');
      checkbox.type = 'checkbox';
      checkbox.name = 'translate_enquiry';
      checkbox.value = '1';
      checkbox.style.cssText = 'width:auto;flex:none;margin-top:3px';
      const caption = document.createElement('span');
      mark(caption,'consent');
      label.append(checkbox,caption);
      anchor.before(label);
    }
  }
  for (const field of document.querySelectorAll('#quoteForm input[name="sample_qty"], #quoteForm input[name="production_qty"]')) {
    if (!field.placeholder) field.placeholder = '500 / TBD';
    field.inputMode = 'text';
  }
  function refresh() {
    document.querySelectorAll('[data-utf-enquiry-key]').forEach(el => {
      const key = el.dataset.utfEnquiryKey;
      el.textContent = selected === 'en' && el.dataset.utfEnquiryEnglish ? el.dataset.utfEnquiryEnglish : t(key);
      el.lang = selected;
      el.dir = selected === 'ar' ? 'rtl' : 'ltr';
    });
    if (widget) {
      widget.lang = selected;
      widget.dir = selected === 'ar' ? 'rtl' : 'ltr';
      const panel = widget.querySelector('.whatsapp-panel');
      panel.querySelector('strong').textContent = 'Unicorn Technoflex · ' + t('title');
      panel.setAttribute('aria-label',t('title'));
      labelNodes.forEach(([node,key]) => node.nodeValue = t(key));
    }
  }
  window.utfEnquiryLanguage = {
    get: () => selected,
    set(code) {
      if (!Object.hasOwn(dictionary,code)) return;
      selected = code;
      refresh();
    },
    t,
    mark,
    status,
    captchaLanguage: () => ['gu','bn','mr','ta'].includes(selected) ? 'auto' : selected.toLowerCase(),
  };
  refresh();
})();
