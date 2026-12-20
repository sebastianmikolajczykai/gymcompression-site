// Strony informacyjne i prawne po angielsku i ukraińsku (wierne tłumaczenia polskich treści z pages.json + pageOverrides).
// Zasady: nic nie dodajemy ani nie zmieniamy merytorycznie. Regulamin i polityki czekają na zatwierdzenie Daniela (także PL).
// Linki wewnętrzne piszemy polskimi adresami (/refund_returns/); shop.ts dokłada prefiks języka (/en/, /uk/).
// {{PHONE}}, {{TEL}}, {{WA}}: numer firmowy z company.phone (src/data/catalog.ts).
// Formularz odstąpienia (PDF) istnieje tylko po polsku, dlatego przy linku jest dopisek.
type PageText = { title: string; html: string; seoDesc: string };

const PDF = '/wp-content/uploads/2025/12/Formularz-zwrotu.pdf';
const ADDR = '<strong>Domarko Plus Sp. z o.o.</strong><br>ul. Karola Szajnochy 3A<br>38-200 Jasło';

export const pagesI18n: Record<'en' | 'uk', Record<string, PageText>> = {
  en: {
    kontakt: {
      title: 'Contact',
      seoDesc: 'Contact Gym Compression: phone and WhatsApp {{PHONE}}, e-mail gymcompression@gmail.com. Domarko Plus Sp. z o.o., ul. Karola Szajnochy 3a, 38-200 Jasło, Poland.',
      html: `<p>Get in touch with us. We are happy to answer questions about our products, orders and cooperation.</p>
<p><strong>Domarko Plus Sp. z o.o.</strong><br>NIP (tax ID): 6852352224<br>ul. Karola Szajnochy 3a<br>38-200 Jasło, Poland</p>
<p>Phone: <a href="tel:{{TEL}}">{{PHONE}}</a> (also <a href="https://wa.me/{{WA}}" rel="noopener">WhatsApp</a>)<br>E-mail: <a href="mailto:gymcompression@gmail.com">gymcompression@gmail.com</a></p>
<p>You can also find us on <a href="https://www.facebook.com/p/Gym-Compression-61557335297718/" rel="noopener">Facebook</a> and <a href="https://www.instagram.com/gymcompression/" rel="noopener">Instagram</a>.</p>
<hr>
<p>Please send returns and complaints to:</p>
<p>${ADDR}, Poland</p>`,
    },
    'wysylka-i-dostawa': {
      title: 'Shipping and delivery: costs and delivery times',
      seoDesc: 'InPost and DPD shipping within Poland, free delivery to an InPost Paczkomat locker and a DPD pickup point. Same day dispatch for orders placed by 13:30 (InPost) or 15:30 (DPD).',
      html: `<p>We ship throughout Poland with InPost and DPD.</p>
<h4>InPost</h4>
<ul><li>Paczkomat parcel locker: <strong>PLN 0</strong></li><li>Courier: <strong>PLN 9.99</strong></li><li>Cash on delivery: <strong>PLN 14.99</strong></li></ul>
<h4>DPD</h4>
<ul><li>Pickup point: <strong>PLN 0</strong></li><li>Courier: <strong>PLN 9.99</strong></li><li>Cash on delivery: <strong>PLN 14.99</strong></li></ul>
<p>For orders of <strong>PLN 250</strong> or more, courier delivery and cash on delivery are free. InPost parcel lockers and DPD pickup points are free for any order value.</p>
<hr>
<h4>Same day dispatch</h4>
<p>We ship on the same working day if you place and pay for your order by <strong>13:30</strong> for InPost delivery or by <strong>15:30</strong> for DPD delivery. Orders placed later are shipped on the next working day.</p>
<hr>
<h4>Delivery time</h4>
<p>Parcels usually arrive within one or two working days of dispatch. During busier periods, for example during promotions and before holidays, delivery may take longer.</p>`,
    },
    refund_returns: {
      title: 'Returns and complaints',
      seoDesc: 'We want you to be fully satisfied with your purchase. A consumer may withdraw from a distance contract within 14 days of receiving the parcel without giving a reason. See how to return an item or file a complaint.',
      html: `<section><p>We want you to be fully satisfied with your purchase. If an ordered product does not meet your expectations, you can return it or file a complaint. Simply, quickly and without stress.</p>
<hr>
<h3>Return (withdrawal from the contract)</h3>
<p>Under the law, a Customer who is a Consumer has the right to withdraw from a distance contract within <strong>14 days</strong> of receiving the parcel, without giving a reason.</p>
<h3>How to return an item, step by step:</h3>
<ol>
<li><strong>Let us know you want to return the item</strong><br>
Send an e-mail to: <a href="mailto:kontakt@gymcompression.pl">kontakt@gymcompression.pl</a><br>
or fill in the withdrawal form (available below).</li>
<li><strong>Pack the product</strong><br>
The item should be complete, clean, without signs of use, in its original packaging (if possible).</li>
<li><strong>Send the parcel to:</strong>
<pre><strong>Domarko Plus Sp. z o.o.</strong>
ul. Karola Szajnochy 3A
38-200 Jasło, Poland
marked „Zwrot – Gym Compression”</pre>
</li>
<li><strong>Keep the proof of postage.</strong></li>
<li><strong>Refund</strong><br>
After we receive and check the parcel, we will refund your money within 14 days.</li>
</ol>
<hr>
<h3>Return conditions</h3>
<ul>
<li>Only <strong>unused, undamaged</strong> products with all tags attached can be returned.</li>
<li>We do not accept parcels sent <strong>cash on delivery.</strong></li>
<li>The Customer bears the cost of sending the item back.</li>
</ul>
<hr>
<h3>Withdrawal form</h3>
<p>Download the return form (PDF):<br>
➡️ <a href="${PDF}">Download the contract withdrawal form (PDF, in Polish)</a></p>
<p>You can put the completed form in the parcel or send it by e-mail to:<br>
<a href="mailto:kontakt@gymcompression.pl">kontakt@gymcompression.pl</a>.</p>
<hr>
<h3>Complaints</h3>
<p>If a product is defective or was damaged in transit, you have the right to file a complaint under the statutory warranty (rękojmia).</p>
<p>To file a complaint, write to us at: <a href="mailto:gymcompression@gmail.com">gymcompression@gmail.com</a></p>
<p>Please include:</p>
<ul>
<li>your order number,</li>
<li>a description of the problem,</li>
<li>photos of the defect (if possible),</li>
<li>your preferred solution (replacement / repair / refund).</li>
</ul>
<p>We will reply within <strong>14 days</strong> at the latest.</p>
</section>`,
    },
    regulamin: {
      title: 'Terms and conditions of the GymCompression online shop',
      seoDesc: 'Terms and conditions of the Gym Compression online shop run by Domarko Plus Sp. z o.o.: ordering, prices and payments, delivery, withdrawal from the contract, complaints and personal data.',
      html: `<p><strong>effective from </strong>01.11.2025</p> <hr> <h3>§1. General provisions</h3> <ol>
<li>The <strong>Gym Compression</strong> online shop, available at <a href="/">https://gymcompression.pl</a>, is run by:<br><strong>Domarko Plus Sp. z o.o.</strong>,<br>ul. Karola Szajnochy 3A, 38-200 Jasło, Poland,<br>NIP (tax ID): <strong>6852352224</strong>, REGON (statistical number): <strong>526390778</strong>,<br>entered in the National Court Register (KRS),<br>e-mail: <strong><a href="mailto:gymcompression@gmail.com">gymcompression@gmail.com</a></strong>,<br>phone: <strong>{{PHONE}}</strong>.</li> <li>These Terms and Conditions set out the rules for using the Online Shop, placing orders and making purchases, as well as the rights and obligations of the Seller and the Customer.</li> <li>The Shop sells sportswear at retail via the Internet.</li> <li>The Customer may contact the Seller by e-mail, contact form, phone or at the postal address given above.</li>
</ol> <hr> <h3><strong>§2. Definitions</strong></h3> <p>The terms used in these Terms and Conditions mean:</p> <ul>
<li>Seller / Administrator: Domarko Plus Sp. z o.o.</li> <li>Shop: the online shop available at <a href="/">https://gymcompression.pl</a>.</li> <li>Customer: a natural person, legal person or organisational unit that makes a purchase in the Shop.</li> <li>Consumer: a Customer who is a natural person making a purchase for purposes not directly related to their business activity.</li> <li>Goods / Product: a movable item offered in the Shop (clothing, sports accessories).</li> <li>Order: the Customer’s declaration of intent aimed at concluding a sales contract.</li> <li>Sales contract: a contract concluded between the Seller and the Customer via the Online Shop.</li>
</ul> <hr> <h3><strong>§3. Using the shop</strong></h3> <ol>
<li>To use the Shop you need:
<ul>
<li>a device with Internet access,</li> <li>a web browser (Chrome, Firefox, Safari, Edge),</li> <li>an active e-mail address.</li>
</ul>
</li> <li>The Customer is obliged to use the Shop in accordance with the law, good practice and these Terms and Conditions.</li> <li>The Customer is prohibited from providing unlawful content.</li>
</ol> <hr> <h3><strong>§4. Placing orders</strong></h3> <ol>
<li>Orders can be placed via the Shop website 24 hours a day, 7 days a week.</li> <li>To place an order, the Customer should:
<ul>
<li>choose a Product and add it to the cart,</li> <li>provide the data needed to fulfil the order,</li> <li>choose the delivery and payment method,</li> <li>accept the Terms and Conditions and the Privacy Policy,</li> <li>confirm the order by clicking the „Kupuję i płacę” (Buy and pay) button.</li>
</ul>
</li> <li>Placing an order means concluding a sales contract between the Customer and the Seller.</li> <li>After placing an order, the Customer receives a confirmation by e-mail.</li>
</ol> <hr> <h3><strong>§5. Prices and payments</strong></h3> <ol>
<li>All prices in the Shop are gross prices (including VAT), expressed in Polish zloty.</li> <li>The price shown for each product is binding at the moment the Customer places the order.</li> <li>The Seller reserves the right to change product prices, introduce new goods to the offer and run and cancel promotions, without affecting orders placed before the changes were introduced.</li> <li>The Customer can pay for the order via the Przelewy24 system, which offers the following payment methods:
<ul>
<li>fast online transfers from most banks in Poland (including mBank, Santander, ING, Pekao, BNP Paribas, Alior, Millennium, VeloBank),</li> <li>BLIK payment (including BLIK Płacę Później, pay later),</li> <li>Visa, MasterCard and Maestro card payment,</li> <li>Google Pay, Apple Pay, Visa Mobile,</li> <li>traditional transfer (standard bank transfer),</li> <li>Przelewy24 Raty instalment payment.</li>
</ul>
</li> <li>Payment for the order must be made within 24 hours of placing the order. If payment is not made within this time, the order may be cancelled.</li> <li>The payment card operator is PayPro SA Agent Rozliczeniowy, ul. Pastelowa 8, 60-198 Poznań, entered in the Register of Entrepreneurs of the National Court Register kept by the District Court Poznań Nowe Miasto i Wilda in Poznań, VIII Commercial Division of the National Court Register, under KRS number 0000347935, NIP 7792369887, REGON 301345068.</li>
</ol> <hr> <h3><strong>§6. Delivery</strong></h3> <ol>
<li>Goods are delivered within Poland and the countries of the European Union.</li> <li>Orders are delivered by courier companies (InPost, DPD).</li> <li>Delivery time within Poland is usually 1 to 3 working days from dispatch.</li> <li>Delivery costs are shown when placing the order.</li> <li>The Customer will receive a shipping confirmation by e-mail.</li>
</ol> <hr> <h3><strong>§7. Withdrawal from the contract (returning goods)</strong></h3> <ol>
<li>A Customer who is a Consumer has the right to withdraw from a distance contract within 14 days without giving a reason.</li> <li>The period runs from the day the goods are received.</li> <li>To withdraw from the contract, the Customer should send a withdrawal statement (for example by e-mail or using the PDF form available on the <strong><a href="/refund_returns/">Returns and complaints</a></strong> page).</li> <li>The goods should be returned within 14 days of submitting the statement.</li> <li>The Customer bears the direct cost of returning the goods.</li> <li>The Seller will refund the amount due within 14 days of receiving the returned product.</li>
</ol> <hr> <h3><strong>§8. Complaints</strong></h3> <ol>
<li>The Seller is liable to the Customer for physical or legal defects of the purchased goods under the statutory warranty provisions (rękojmia, Polish Civil Code).</li> <li>Complaints should be submitted by e-mail to: <strong><a href="mailto:gymcompression@gmail.com">gymcompression@gmail.com</a></strong>, stating:
<ul>
<li>the order number,</li> <li>a description of the defect,</li> <li>a photo of the product.</li>
</ul>
</li> <li>The complaint will be processed within 14 days.</li> <li>If the complaint is accepted, the Seller will replace the product with a new one or refund the full purchase amount.</li>
</ol> <hr> <h3><strong>§9. Personal data and cookies</strong></h3> <ol>
<li>The controller of personal data is <strong>Domarko Plus Sp. z o.o.</strong></li> <li>Data is processed in accordance with the GDPR (RODO) for the purposes of:
<ul>
<li>fulfilling the order,</li> <li>handling the Customer account,</li> <li>marketing activities (with the Customer’s consent).</li>
</ul>
</li> <li>Detailed data protection rules are described in the <a href="/polityka-prywatnosci/">Privacy Policy</a>.</li> <li>The Shop uses cookies for analytical and marketing purposes. Details are in the <a href="/polityka-cookies/">Cookie Policy</a>.</li>
</ol> <hr> <h3><strong>§10. Liability and limitations</strong></h3> <ol>
<li>The Seller is not liable for:
<ul>
<li>Customer errors when placing an order,</li> <li>delays caused by courier companies,</li> <li>incorrect address details.</li>
</ul>
</li> <li>Product photos may differ slightly from the actual appearance, which does not affect their functional properties.</li>
</ol> <hr> <h3><strong>§11. Final provisions</strong></h3> <ol>
<li>In matters not covered by these Terms and Conditions, the following apply:
<ul>
<li>the Polish Civil Code,</li> <li>the Consumer Rights Act,</li> <li>the Act on Providing Services by Electronic Means.</li>
</ul>
</li> <li>Disputes arising from the sales contract will be resolved by the competent court under Polish law.</li> <li>These Terms and Conditions enter into force on the day of publication on the Shop website.</li>
</ol> <hr>`,
    },
    'polityka-prywatnosci': {
      title: 'Privacy policy',
      seoDesc: 'Privacy policy of the Gym Compression shop: who the controller of personal data is, what data we process and why, who we share it with, how long we keep it and what rights you have.',
      html: `<p><strong>Effective from: 01.11.2025</strong></p>
<h2>1. Controller of personal data</h2>
<p>The controller of personal data is:</p>
<p><strong>Domarko Plus Sp. z o.o.</strong><br>
ul. Karola Szajnochy 3A, 38-200 Jasło<br>
NIP (tax ID): 6852352224<br>
e-mail address: <a href="mailto:gymcompression@gmail.com">gymcompression@gmail.com</a></p>
<p>The controller takes care of the security of personal data and ensures that it is processed in accordance with applicable law, in particular <strong>Regulation (EU) 2016/679 of the European Parliament and of the Council (GDPR)</strong>.</p>
<h2>2. Scope of data processed</h2>
<p>In the course of running the shop, the following data may be processed:</p>
<ul>
<li>first and last name,</li>
<li>e-mail address,</li>
<li>delivery address and billing address,</li>
<li>phone number,</li>
<li>invoice details (NIP tax ID, company name),</li>
<li>history of orders, payments and complaints.</li>
</ul>
<p>Data is processed only to the extent necessary for:<br>
fulfilling orders, handling the customer account, handling complaints, contact about the order and marketing activities (with the user’s consent).</p>
<h2>3. Legal basis for processing</h2>
<ul>
<li>Art. 6(1)(b) GDPR: to perform the sales contract,</li>
<li>Art. 6(1)(c) GDPR: to fulfil legal obligations,</li>
<li>Art. 6(1)(a) GDPR: on the basis of consent (for example the newsletter),</li>
<li>Art. 6(1)(f) GDPR: in the legitimate interest of the controller (for example securing claims).</li>
</ul>
<h2>4. Sharing data</h2>
<p>Data may be shared with entities cooperating with the controller, such as:</p>
<ul>
<li>courier companies (InPost, DPD, Poczta Polska),</li>
<li>payment operators (Przelewy24),</li>
<li>an accounting office,</li>
<li>IT system and hosting providers.</li>
</ul>
<p>Data is not transferred outside the European Economic Area (EEA).</p>
<h2>5. Data retention period</h2>
<ul>
<li>order data: 5 years (in accordance with tax regulations),</li>
<li>marketing data: until consent is withdrawn,</li>
<li>technical data (cookies): in accordance with the Cookie Policy.</li>
</ul>
<h2>6. User rights</h2>
<p>Every data subject has the right to:</p>
<ul>
<li>access their data,</li>
<li>rectify their data,</li>
<li>erasure of their data („the right to be forgotten”),</li>
<li>restriction of processing,</li>
<li>data portability,</li>
<li>object,</li>
<li>withdraw consent at any time.</li>
</ul>
<p>Requests can be sent to the e-mail address: <a href="mailto:gymcompression@gmail.com">gymcompression@gmail.com</a></p>
<h2>7. Cookies and analytics</h2>
<p>The shop uses cookies in accordance with a separate <a href="/polityka-cookies/">Cookie Policy</a>.<br>
Analytics tools such as Google Analytics and Meta Pixel are also used, only with the user’s consent.</p>
<h2>8. Data security</h2>
<p>The controller uses technical and organisational measures to protect data, including:</p>
<ul>
<li>an SSL certificate,</li>
<li>encrypted connections to the server,</li>
<li>restricted access to the administration panel,</li>
<li>regular data backups.</li>
</ul>
<h2>9. Changes to the privacy policy</h2>
<p>The controller reserves the right to make changes to this policy. Each change will be published on <strong>gymcompression.pl</strong> together with the date of the update.</p>`,
    },
    'polityka-cookies': {
      title: 'Cookie Policy',
      seoDesc: 'Cookie Policy of the Gym Compression online shop: what cookies are, which types we use and why, third party cookies and how to manage cookies in your browser.',
      html: `<p>This Cookie Policy sets out the rules for the use of cookies by the <strong>Gym Compression</strong> online shop, available at<br>
<a href="/">https://gymcompression.pl</a>.</p>
<h2>1. What cookies are</h2>
<p>Cookies are small text files saved on the user’s end device (for example a computer or smartphone) that are used when browsing websites.<br>
Cookies contain, among other things, the name of the website, how long they are stored on the device and a unique number.</p>
<h2>2. Which cookies are used</h2>
<p>Our shop uses the following types of cookies:</p>
<ul>
<li><strong>Necessary cookies</strong>: enable the shop to work properly (for example the cart, logging in, payments).</li>
<li><strong>Analytical cookies</strong>: help us understand how users use the shop (for example Google Analytics).</li>
<li><strong>Marketing cookies</strong>: allow the ads shown to be tailored to the user’s interests (for example Meta Pixel, Google Ads).</li>
<li><strong>Functional cookies</strong>: remember settings chosen by the user (for example the contents of the cart).</li>
</ul>
<h2>3. Purposes of using cookies</h2>
<p>Cookies are used to:</p>
<ul>
<li>ensure the website works properly,</li>
<li>create statistics that help us improve the shop,</li>
<li>handle payment systems (for example Przelewy24),</li>
<li>personalise advertising content,</li>
<li>make the shop’s features easier to use (for example remembering the contents of the cart).</li>
</ul>
<h2>4. Managing cookies</h2>
<p>The user can change cookie settings in their web browser at any time, for example by blocking their automatic handling or by setting notifications each time they are saved.<br>
Restricting the use of cookies may, however, affect some of the shop’s functions.</p>
<h2>5. Third party cookies</h2>
<p>The shop may use cookies from external partners, such as:</p>
<ul>
<li>Google (Google Analytics, Google Ads),</li>
<li>Meta (Facebook Pixel),</li>
<li>Przelewy24 (payment handling),</li>
<li>InPost (parcel tracking and the parcel locker map).</li>
</ul>
<p>These entities may also process data for their own purposes in accordance with their own privacy policies.</p>
<h2>6. Changes to the Cookie Policy</h2>
<p>The controller reserves the right to make changes to this Cookie Policy, in particular in connection with technological or legal changes.</p>`,
    },
  },
  uk: {
    kontakt: {
      title: 'Контакти',
      seoDesc: 'Контакти Gym Compression: телефон і WhatsApp {{PHONE}}, e-mail gymcompression@gmail.com. Domarko Plus Sp. z o.o., ul. Karola Szajnochy 3a, 38-200 Jasło, Польща.',
      html: `<p>Зв’яжіться з нами. Ми охоче відповімо на запитання про товари, замовлення та співпрацю.</p>
<p><strong>Domarko Plus Sp. z o.o.</strong><br>NIP (податковий номер): 6852352224<br>ul. Karola Szajnochy 3a<br>38-200 Jasło, Польща</p>
<p>Телефон: <a href="tel:{{TEL}}">{{PHONE}}</a> (також <a href="https://wa.me/{{WA}}" rel="noopener">WhatsApp</a>)<br>E-mail: <a href="mailto:gymcompression@gmail.com">gymcompression@gmail.com</a></p>
<p>Ви також знайдете нас у <a href="https://www.facebook.com/p/Gym-Compression-61557335297718/" rel="noopener">Facebook</a> та <a href="https://www.instagram.com/gymcompression/" rel="noopener">Instagram</a>.</p>
<hr>
<p>Повернення та рекламації просимо надсилати на адресу:</p>
<p>${ADDR}, Польща</p>`,
    },
    'wysylka-i-dostawa': {
      title: 'Відправлення та доставка: вартість і терміни',
      seoDesc: 'Доставка InPost і DPD по Польщі, у поштомат InPost і пункт DPD безкоштовно. Відправляємо в той самий день при замовленні до 13:30 (InPost) або 15:30 (DPD).',
      html: `<p>Ми відправляємо по всій Польщі через InPost і DPD.</p>
<h4>InPost</h4>
<ul><li>Поштомат (Paczkomat): <strong>0 PLN</strong></li><li>Кур’єр: <strong>9,99 PLN</strong></li><li>Накладений платіж: <strong>14,99 PLN</strong></li></ul>
<h4>DPD</h4>
<ul><li>Пункт видачі: <strong>0 PLN</strong></li><li>Кур’єр: <strong>9,99 PLN</strong></li><li>Накладений платіж: <strong>14,99 PLN</strong></li></ul>
<p>При замовленні від <strong>250 PLN</strong> доставка кур’єром і накладений платіж безкоштовні. Поштомат InPost і пункт DPD безкоштовні при будь-якій сумі.</p>
<hr>
<h4>Відправлення в той самий день</h4>
<p>Ми відправляємо замовлення в той самий робочий день, якщо ви оформите й оплатите його до <strong>13:30</strong> при доставці InPost або до <strong>15:30</strong> при доставці DPD. Замовлення, оформлені пізніше, відправляємо наступного робочого дня.</p>
<hr>
<h4>Термін доставки</h4>
<p>Посилки зазвичай доходять протягом одного або двох робочих днів після відправлення. У періоди підвищеного навантаження, наприклад під час акцій і перед святами, доставка може тривати довше.</p>`,
    },
    refund_returns: {
      title: 'Повернення та рекламації',
      seoDesc: 'Ми хочемо, щоб ви були повністю задоволені покупкою. Споживач може відмовитися від дистанційного договору протягом 14 днів після отримання посилки без пояснення причин. Дізнайтеся, як повернути товар або подати рекламацію.',
      html: `<section><p>Ми хочемо, щоб ви були повністю задоволені покупкою. Якщо ж замовлений товар не відповідає вашим очікуванням, ви можете його повернути або подати рекламацію. Просто, швидко і без стресу.</p>
<hr>
<h3>Повернення (відмова від договору)</h3>
<p>Відповідно до законодавства Клієнт, який є Споживачем, має право відмовитися від договору, укладеного дистанційно, протягом <strong>14 днів</strong> з моменту отримання посилки без пояснення причин.</p>
<h3>Як повернути товар крок за кроком:</h3>
<ol>
<li><strong>Повідомте нас про бажання повернути товар</strong><br>
Надішліть лист на адресу: <a href="mailto:kontakt@gymcompression.pl">kontakt@gymcompression.pl</a><br>
або заповніть форму відмови від договору (доступна нижче).</li>
<li><strong>Запакуйте товар</strong><br>
Товар має бути комплектним, чистим, без слідів використання, в оригінальній упаковці (якщо можливо).</li>
<li><strong>Надішліть посилку на адресу:</strong>
<pre><strong>Domarko Plus Sp. z o.o.</strong>
ul. Karola Szajnochy 3A
38-200 Jasło, Польща
з позначкою „Zwrot – Gym Compression”</pre>
</li>
<li><strong>Збережіть підтвердження відправлення посилки.</strong></li>
<li><strong>Повернення коштів</strong><br>
Після отримання та перевірки посилки ми повернемо вам гроші протягом 14 днів.</li>
</ol>
<hr>
<h3>Умови повернення</h3>
<ul>
<li>Поверненню підлягають лише <strong>невикористані, непошкоджені</strong> товари з усіма бирками.</li>
<li>Ми не приймаємо посилки, надіслані <strong>накладеним платежем.</strong></li>
<li>Витрати на повернення товару несе Клієнт.</li>
</ul>
<hr>
<h3>Форма відмови від договору</h3>
<p>Завантажте форму повернення (PDF):<br>
➡️ <a href="${PDF}">Завантажити форму відмови від договору (PDF, польською)</a></p>
<p>Заповнену форму можна додати до посилки або надіслати електронною поштою на адресу:<br>
<a href="mailto:kontakt@gymcompression.pl">kontakt@gymcompression.pl</a>.</p>
<hr>
<h3>Рекламації</h3>
<p>Якщо товар має дефект або був пошкоджений під час транспортування, ви маєте право подати рекламацію в межах гарантії продавця (rękojmia).</p>
<p>Щоб подати рекламацію, напишіть нам на адресу: <a href="mailto:gymcompression@gmail.com">gymcompression@gmail.com</a></p>
<p>У листі вкажіть:</p>
<ul>
<li>номер замовлення,</li>
<li>опис проблеми,</li>
<li>фото дефекту (якщо можливо),</li>
<li>бажаний спосіб вирішення (заміна / ремонт / повернення грошей).</li>
</ul>
<p>Ми відповімо щонайпізніше протягом <strong>14 днів</strong>.</p>
</section>`,
    },
    regulamin: {
      title: 'Правила інтернет-магазину GymCompression',
      seoDesc: 'Правила інтернет-магазину Gym Compression, який веде Domarko Plus Sp. z o.o.: оформлення замовлень, ціни та оплата, доставка, відмова від договору, рекламації та персональні дані.',
      html: `<p><strong>діють з </strong>01.11.2025</p> <hr> <h3>§1. Загальні положення</h3> <ol>
<li>Інтернет-магазин <strong>Gym Compression</strong>, що працює за адресою <a href="/">https://gymcompression.pl</a>, веде:<br><strong>Domarko Plus Sp. z o.o.</strong>,<br>ul. Karola Szajnochy 3A, 38-200 Jasło, Польща,<br>NIP (податковий номер): <strong>6852352224</strong>, REGON (статистичний номер): <strong>526390778</strong>,<br>внесена до Національного судового реєстру (KRS),<br>e-mail: <strong><a href="mailto:gymcompression@gmail.com">gymcompression@gmail.com</a></strong>,<br>тел.: <strong>{{PHONE}}</strong>.</li> <li>Ці Правила визначають порядок користування Інтернет-магазином, оформлення замовлень, здійснення покупок, а також права та обов’язки Продавця і Клієнта.</li> <li>Магазин здійснює роздрібний продаж спортивного одягу через мережу Інтернет.</li> <li>Клієнт може зв’язатися з Продавцем електронною поштою, через контактну форму, телефоном або за поштовою адресою, зазначеною вище.</li>
</ol> <hr> <h3><strong>§2. Визначення</strong></h3> <p>Терміни, вжиті в Правилах, означають:</p> <ul>
<li>Продавець / Адміністратор: Domarko Plus Sp. z o.o.</li> <li>Магазин: інтернет-магазин, доступний за адресою <a href="/">https://gymcompression.pl</a>.</li> <li>Клієнт: фізична особа, юридична особа або організаційна одиниця, яка здійснює покупку в Магазині.</li> <li>Споживач: Клієнт, який є фізичною особою і здійснює покупку з метою, не пов’язаною безпосередньо з підприємницькою діяльністю.</li> <li>Товар / Продукт: рухома річ, що пропонується в Магазині (одяг, спортивні аксесуари).</li> <li>Замовлення: волевиявлення Клієнта, спрямоване на укладення договору купівлі-продажу.</li> <li>Договір купівлі-продажу: договір, що укладається між Продавцем і Клієнтом через Інтернет-магазин.</li>
</ul> <hr> <h3><strong>§3. Користування магазином</strong></h3> <ol>
<li>Для користування Магазином необхідні:
<ul>
<li>пристрій з доступом до Інтернету,</li> <li>веб-браузер (Chrome, Firefox, Safari, Edge),</li> <li>активна адреса електронної пошти.</li>
</ul>
</li> <li>Клієнт зобов’язаний користуватися Магазином відповідно до закону, добрих звичаїв і цих Правил.</li> <li>Клієнту заборонено надавати протиправний контент.</li>
</ol> <hr> <h3><strong>§4. Оформлення замовлень</strong></h3> <ol>
<li>Замовлення можна оформлювати через сайт Магазину цілодобово, 7 днів на тиждень.</li> <li>Щоб оформити замовлення, Клієнт повинен:
<ul>
<li>вибрати Товар і додати його до кошика,</li> <li>вказати дані, необхідні для виконання замовлення,</li> <li>вибрати спосіб доставки та оплати,</li> <li>прийняти Правила та Політику конфіденційності,</li> <li>підтвердити замовлення, натиснувши кнопку „Kupuję i płacę” (Купую і плачу).</li>
</ul>
</li> <li>Оформлення замовлення означає укладення договору купівлі-продажу між Клієнтом і Продавцем.</li> <li>Після оформлення замовлення Клієнт отримує підтвердження електронною поштою.</li>
</ol> <hr> <h3><strong>§5. Ціни та оплата</strong></h3> <ol>
<li>Усі ціни в Магазині є цінами брутто (з ПДВ), вказаними в польських злотих.</li> <li>Ціна, вказана біля кожного товару, є обов’язковою на момент оформлення замовлення Клієнтом.</li> <li>Продавець залишає за собою право змінювати ціни на товари, вводити нові товари до асортименту, а також проводити та скасовувати акції, що не впливає на замовлення, оформлені до дати внесення змін.</li> <li>Клієнт може оплатити замовлення через систему Przelewy24, яка пропонує такі способи оплати:
<ul>
<li>швидкі онлайн-перекази з більшості банків Польщі (зокрема mBank, Santander, ING, Pekao, BNP Paribas, Alior, Millennium, VeloBank),</li> <li>оплата BLIK (зокрема BLIK Płacę Później, оплата пізніше),</li> <li>оплата карткою Visa, MasterCard, Maestro,</li> <li>Google Pay, Apple Pay, Visa Mobile,</li> <li>традиційний переказ (стандартний банківський переказ),</li> <li>оплата частинами Przelewy24 Raty.</li>
</ul>
</li> <li>Оплату замовлення необхідно здійснити протягом 24 годин з моменту його оформлення. Якщо оплату не буде здійснено в цей термін, замовлення може бути скасовано.</li> <li>Оператором платіжних карток є PayPro SA Agent Rozliczeniowy, ul. Pastelowa 8, 60-198 Poznań, внесений до Реєстру підприємців Національного судового реєстру, який веде Районний суд Познань Нове Място і Вільда в Познані, VIII Господарський відділ Національного судового реєстру, під номером KRS 0000347935, NIP 7792369887, REGON 301345068.</li>
</ol> <hr> <h3><strong>§6. Доставка</strong></h3> <ol>
<li>Доставка товару здійснюється на території Польщі та країн Європейського Союзу.</li> <li>Замовлення доставляють кур’єрські компанії (InPost, DPD).</li> <li>Термін доставки по Польщі зазвичай становить від 1 до 3 робочих днів з моменту відправлення.</li> <li>Вартість доставки вказується під час оформлення замовлення.</li> <li>Клієнт отримає підтвердження відправлення посилки електронною поштою.</li>
</ol> <hr> <h3><strong>§7. Відмова від договору (повернення товару)</strong></h3> <ol>
<li>Клієнт, який є Споживачем, має право відмовитися від договору, укладеного дистанційно, протягом 14 днів без пояснення причин.</li> <li>Термін відраховується від дня отримання товару.</li> <li>Щоб відмовитися від договору, Клієнт повинен надіслати заяву про відмову (наприклад електронною поштою або за допомогою форми PDF, доступної на сторінці <strong><a href="/refund_returns/">Повернення та рекламації</a></strong>).</li> <li>Товар слід повернути протягом 14 днів з моменту подання заяви.</li> <li>Клієнт несе прямі витрати на повернення товару.</li> <li>Продавець поверне належну суму протягом 14 днів з дня отримання повернутого товару.</li>
</ol> <hr> <h3><strong>§8. Рекламації</strong></h3> <ol>
<li>Продавець несе відповідальність перед Клієнтом за фізичні або юридичні недоліки придбаного товару на підставі положень про гарантію продавця (rękojmia, Цивільний кодекс Польщі).</li> <li>Рекламацію слід подати електронною поштою на адресу: <strong><a href="mailto:gymcompression@gmail.com">gymcompression@gmail.com</a></strong>, вказавши:
<ul>
<li>номер замовлення,</li> <li>опис недоліку,</li> <li>фото товару.</li>
</ul>
</li> <li>Рекламацію буде розглянуто протягом 14 днів.</li> <li>У разі визнання рекламації Продавець замінить товар на новий або поверне повну суму покупки.</li>
</ol> <hr> <h3><strong>§9. Персональні дані та файли cookie</strong></h3> <ol>
<li>Адміністратором персональних даних є <strong>Domarko Plus Sp. z o.o.</strong></li> <li>Дані обробляються відповідно до положень GDPR (RODO) з метою:
<ul>
<li>виконання замовлення,</li> <li>обслуговування облікового запису Клієнта,</li> <li>маркетингової діяльності (за згодою Клієнта).</li>
</ul>
</li> <li>Детальні правила захисту даних описані в <a href="/polityka-prywatnosci/">Політиці конфіденційності</a>.</li> <li>Магазин використовує файли cookie з аналітичною та маркетинговою метою. Подробиці в <a href="/polityka-cookies/">Політиці файлів cookie</a>.</li>
</ol> <hr> <h3><strong>§10. Відповідальність і обмеження</strong></h3> <ol>
<li>Продавець не несе відповідальності за:
<ul>
<li>помилки Клієнта під час оформлення замовлення,</li> <li>затримки, спричинені роботою кур’єрських компаній,</li> <li>неправильні адресні дані.</li>
</ul>
</li> <li>Фотографії товарів можуть дещо відрізнятися від фактичного вигляду, що не впливає на їхні експлуатаційні властивості.</li>
</ol> <hr> <h3><strong>§11. Прикінцеві положення</strong></h3> <ol>
<li>У питаннях, не врегульованих цими Правилами, застосовуються положення:
<ul>
<li>Цивільного кодексу Польщі,</li> <li>Закону про права споживачів,</li> <li>Закону про надання послуг електронними засобами.</li>
</ul>
</li> <li>Спори, що виникають з договору купівлі-продажу, розглядаються компетентним судом відповідно до польського законодавства.</li> <li>Правила набувають чинності з дня їх публікації на сайті Магазину.</li>
</ol> <hr>`,
    },
    'polityka-prywatnosci': {
      title: 'Політика конфіденційності',
      seoDesc: 'Політика конфіденційності магазину Gym Compression: хто є адміністратором персональних даних, які дані ми обробляємо і навіщо, кому їх передаємо, як довго зберігаємо і які у вас права.',
      html: `<p><strong>Діє з: 01.11.2025</strong></p>
<h2>1. Адміністратор персональних даних</h2>
<p>Адміністратором персональних даних є:</p>
<p><strong>Domarko Plus Sp. z o.o.</strong><br>
ul. Karola Szajnochy 3A, 38-200 Jasło<br>
NIP (податковий номер): 6852352224<br>
адреса e-mail: <a href="mailto:gymcompression@gmail.com">gymcompression@gmail.com</a></p>
<p>Адміністратор дбає про безпеку персональних даних і гарантує, що вони обробляються відповідно до чинного законодавства, зокрема <strong>Регламенту (ЄС) 2016/679 Європейського Парламенту і Ради (GDPR)</strong>.</p>
<h2>2. Обсяг даних, що обробляються</h2>
<p>У межах діяльності магазину можуть оброблятися такі дані:</p>
<ul>
<li>ім’я та прізвище,</li>
<li>адреса електронної пошти,</li>
<li>адреса доставки та платіжна адреса,</li>
<li>номер телефону,</li>
<li>дані для рахунку-фактури (NIP, назва компанії),</li>
<li>історія замовлень, платежів і рекламацій.</li>
</ul>
<p>Дані обробляються лише в обсязі, необхідному для:<br>
виконання замовлення, обслуговування облікового запису клієнта, розгляду рекламацій, зв’язку щодо замовлення та маркетингової діяльності (за згодою користувача).</p>
<h2>3. Правова підстава обробки</h2>
<ul>
<li>ст. 6 п. 1 літ. b GDPR: для виконання договору купівлі-продажу,</li>
<li>ст. 6 п. 1 літ. c GDPR: для виконання юридичних обов’язків,</li>
<li>ст. 6 п. 1 літ. a GDPR: на підставі згоди (наприклад розсилка новин),</li>
<li>ст. 6 п. 1 літ. f GDPR: у законному інтересі адміністратора (наприклад захист від претензій).</li>
</ul>
<h2>4. Передача даних</h2>
<p>Дані можуть передаватися суб’єктам, які співпрацюють з адміністратором, зокрема:</p>
<ul>
<li>кур’єрським компаніям (InPost, DPD, Poczta Polska),</li>
<li>платіжним операторам (Przelewy24),</li>
<li>бухгалтерській фірмі,</li>
<li>постачальникам ІТ-систем і хостингу.</li>
</ul>
<p>Дані не передаються за межі Європейської економічної зони (ЄЕЗ).</p>
<h2>5. Термін зберігання даних</h2>
<ul>
<li>дані, пов’язані із замовленнями: 5 років (відповідно до податкового законодавства),</li>
<li>маркетингові дані: до відкликання згоди,</li>
<li>технічні дані (cookie): відповідно до Політики файлів cookie.</li>
</ul>
<h2>6. Права користувача</h2>
<p>Кожна особа, якої стосуються дані, має право на:</p>
<ul>
<li>доступ до своїх даних,</li>
<li>виправлення даних,</li>
<li>видалення даних („право на забуття”),</li>
<li>обмеження обробки,</li>
<li>перенесення даних,</li>
<li>заперечення,</li>
<li>відкликання згоди в будь-який момент.</li>
</ul>
<p>Запити можна надсилати на адресу e-mail: <a href="mailto:gymcompression@gmail.com">gymcompression@gmail.com</a></p>
<h2>7. Файли cookie та аналітика</h2>
<p>Магазин використовує файли cookie відповідно до окремої <a href="/polityka-cookies/">Політики файлів cookie</a>.<br>
Також використовуються аналітичні інструменти, такі як Google Analytics і Meta Pixel, лише за згодою користувача.</p>
<h2>8. Захист даних</h2>
<p>Адміністратор застосовує технічні та організаційні заходи для захисту даних, зокрема:</p>
<ul>
<li>сертифікат SSL,</li>
<li>зашифровані з’єднання із сервером,</li>
<li>обмежений доступ до адміністративної панелі,</li>
<li>регулярне резервне копіювання даних.</li>
</ul>
<h2>9. Зміни в політиці конфіденційності</h2>
<p>Адміністратор залишає за собою право вносити зміни до цієї політики. Кожна зміна буде опублікована на сайті <strong>gymcompression.pl</strong> із датою оновлення.</p>`,
    },
    'polityka-cookies': {
      title: 'Політика файлів cookie',
      seoDesc: 'Політика файлів cookie інтернет-магазину Gym Compression: що таке файли cookie, які типи ми використовуємо і навіщо, cookie третіх сторін і як керувати ними у браузері.',
      html: `<p>Ця Політика файлів cookie визначає правила використання файлів cookie інтернет-магазином <strong>Gym Compression</strong>, доступним за адресою<br>
<a href="/">https://gymcompression.pl</a>.</p>
<h2>1. Що таке файли cookie</h2>
<p>Файли cookie („куки”) це невеликі текстові файли, які зберігаються на кінцевому пристрої користувача (наприклад комп’ютері, смартфоні) і використовуються під час перегляду вебсайтів.<br>
Файли cookie містять, зокрема, назву вебсайту, термін їх зберігання на пристрої та унікальний номер.</p>
<h2>2. Які файли cookie використовуються</h2>
<p>У нашому магазині ми використовуємо такі типи файлів cookie:</p>
<ul>
<li><strong>Необхідні cookie</strong>: забезпечують правильну роботу магазину (наприклад кошик, вхід в обліковий запис, платежі).</li>
<li><strong>Аналітичні cookie</strong>: допомагають нам зрозуміти, як користувачі користуються магазином (наприклад Google Analytics).</li>
<li><strong>Маркетингові cookie</strong>: дозволяють адаптувати показувану рекламу до інтересів користувача (наприклад Meta Pixel, Google Ads).</li>
<li><strong>Функціональні cookie</strong>: запам’ятовують налаштування, вибрані користувачем (наприклад вміст кошика).</li>
</ul>
<h2>3. Цілі використання файлів cookie</h2>
<p>Файли cookie використовуються для того, щоб:</p>
<ul>
<li>забезпечити правильну роботу сайту,</li>
<li>створювати статистику, яка допомагає покращувати магазин,</li>
<li>обслуговувати платіжні системи (наприклад Przelewy24),</li>
<li>персоналізувати рекламний контент,</li>
<li>полегшити користування функціями магазину (наприклад запам’ятовування вмісту кошика).</li>
</ul>
<h2>4. Керування файлами cookie</h2>
<p>Користувач може будь-коли змінити налаштування файлів cookie у своєму браузері, наприклад заблокувати їх автоматичну обробку або увімкнути сповіщення про кожне їх збереження.<br>
Однак обмеження використання файлів cookie може вплинути на деякі функції магазину.</p>
<h2>5. Файли cookie третіх сторін</h2>
<p>У магазині можуть використовуватися файли cookie зовнішніх партнерів, таких як:</p>
<ul>
<li>Google (Google Analytics, Google Ads),</li>
<li>Meta (Facebook Pixel),</li>
<li>Przelewy24 (обслуговування платежів),</li>
<li>InPost (відстеження посилок і карта поштоматів).</li>
</ul>
<p>Ці суб’єкти також можуть обробляти дані для власних цілей відповідно до своїх політик конфіденційності.</p>
<h2>6. Зміни в Політиці файлів cookie</h2>
<p>Адміністратор залишає за собою право вносити зміни до цієї Політики файлів cookie, зокрема у зв’язку з технологічними або правовими змінами.</p>`,
    },
  },
};
