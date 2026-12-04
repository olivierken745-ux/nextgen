-- Live QA / client text + menu + geo fixes (phpMyAdmin pe run karo)
-- Safe to re-run

-- Footer wording (India-focused, cleaner)
UPDATE footers SET
  shiping = '{"en":"Shipping Across India"}',
  mobile  = '{"en":"Dedicated Support"}',
  `return` = '{"en":"Easy Replacement Support"}',
  money   = '{"en":"Quality Assured Products"}',
  footer2 = '{"en":"Customer Care"}',
  footer3 = '{"en":"Policies"}',
  footer4 = '{"en":"Quick Links"}',
  updated_at = NOW()
WHERE id = 1;

-- Site title / copyright / brand unify
-- Contact: address is UAE-only → use UAE phone (+971), not India 09625252523
UPDATE genrals SET
  project_name = 'Global NextGen Medical Sciences',
  title = 'Medical Diagnostics & Supplies | India',
  copyright = '© 2026 Global NextGen Medical Sciences. All Rights Reserved.',
  mobile = '+971 55 188 6195',
  address = '6th floor, Meydan Grandstand, Meydan Road, Nad Al Sheba, Dubai, UAE',
  updated_at = NOW()
WHERE id = 1;

UPDATE whatsapp_settings SET
  phone_no = '971551886195',
  updated_at = NOW()
WHERE id = (SELECT id FROM (SELECT MIN(id) AS id FROM whatsapp_settings) t);

UPDATE seos SET
  project_name = 'Global NextGen Medical Sciences',
  metadata_des = 'Global NextGen Medical Sciences — rapid test kits, analyzers, diabetes care and hospital consumables for labs and hospitals across India.'
WHERE id = 1;

UPDATE stores SET
  name = 'Global NextGen Medical Sciences',
  updated_at = NOW()
WHERE id = 1;

-- Remove Emart leftovers from invoice prefixes
UPDATE invoices SET
  order_prefix = 'ORD',
  prefix = 'INV',
  postfix = '',
  inv_start = IFNULL(NULLIF(inv_start,''), '1001'),
  cod_prefix = 'COD',
  cod_postfix = '',
  terms = 'Thank you for ordering from Global NextGen Medical Sciences.'
WHERE id = (SELECT id FROM (SELECT MIN(id) AS id FROM invoices) t);

UPDATE offer_popups SET
  heading = '{"en": "Welcome to Global NextGen Medical Sciences"}',
  subheading = '{"en": "Trusted Diagnostics for Hospitals & Labs"}',
  description = '{"en": "Shop rapid test kits, analyzers, diabetes care and hospital consumables — quality IVD solutions across India."}',
  updated_at = NOW()
WHERE id = 1;

UPDATE terms_settings SET
  description = '<p>By creating an account on Global NextGen Medical Sciences you agree to our terms of use, privacy policy, and applicable Indian laws.</p>',
  updated_at = NOW()
WHERE `key` = 'user-register-term';

UPDATE terms_settings SET
  description = '<p>By applying as a seller on Global NextGen Medical Sciences you agree to our seller terms and marketplace policies.</p>',
  updated_at = NOW()
WHERE `key` = 'seller-register-term';

-- Temporary: hide offer popup until content/images fully ready
UPDATE offer_popups SET enable_popup = 0 WHERE id = 1;

-- Menus: working links only (no empty flash/blog)
UPDATE menus SET title='{"en":"Home"}', link_by='url', url='/', cat_id=NULL, page_id=NULL, status=1, position=1 WHERE id=1;
UPDATE menus SET title='{"en":"Shop"}', link_by='url', url='/shop', cat_id=NULL, page_id=NULL, status=1, position=2 WHERE id=2;
UPDATE menus SET title='{"en":"Rapid Tests"}', link_by='url', url='/shop?category=1', cat_id=NULL, page_id=NULL, status=1, position=3 WHERE id=3;
UPDATE menus SET title='{"en":"About Us"}', link_by='url', url='/about-us', cat_id=NULL, page_id=NULL, status=1, position=4 WHERE id=4;

-- Ensure admin can login (Spatie role)
INSERT INTO model_has_roles (role_id, model_type, model_id)
SELECT 1, 'App\\User', 1 FROM DUAL
WHERE NOT EXISTS (
  SELECT 1 FROM model_has_roles WHERE model_id = 1 AND role_id = 1
);

-- ========== GEO (India + UAE) ==========
INSERT INTO allcountry (id, iso, name, nicename, iso3, numcode, phonecode)
VALUES (101, 'IN', 'INDIA', 'India', 'IND', 356, 91)
ON DUPLICATE KEY UPDATE nicename='India', iso3='IND', phonecode=91;

-- UAE (ISO3 = ARE) — required before enabling in countries table
INSERT INTO allcountry (id, iso, name, nicename, iso3, numcode, phonecode)
VALUES (229, 'AE', 'UNITED ARAB EMIRATES', 'United Arab Emirates', 'ARE', 784, 971)
ON DUPLICATE KEY UPDATE nicename='United Arab Emirates', iso3='ARE', iso='AE', phonecode=971;

INSERT INTO countries (country, created_at, updated_at)
SELECT 'IND', NOW(), NOW() FROM DUAL
WHERE NOT EXISTS (SELECT 1 FROM countries WHERE country='IND');

INSERT INTO countries (country, created_at, updated_at)
SELECT 'ARE', NOW(), NOW() FROM DUAL
WHERE NOT EXISTS (SELECT 1 FROM countries WHERE country='ARE');

-- UAE emirates (theme ids 3796+) + populated cities
-- Cleanup accidental custom ids if previously inserted
DELETE FROM allcities WHERE state_id IN (401,402,403,404,405,406,407) AND id BETWEEN 20001 AND 20050;
DELETE FROM allstates WHERE id IN (401,402,403,404,405,406,407) AND country_id=229;

INSERT INTO allstates (id, name, country_id) VALUES
(3796,'Abu Dhabi',229),(3797,'Ajman',229),(3798,'Dubai',229),
(3799,'Ras Al Khaimah',229),(3800,'Sharjah',229),(3802,'Umm Al Quwain',229),(3803,'Fujairah',229)
ON DUPLICATE KEY UPDATE name=VALUES(name), country_id=VALUES(country_id);

INSERT INTO allcities (id, name, state_id, pincode, updated_at) VALUES
-- Abu Dhabi
(50001,'Abu Dhabi City',3796,'00000',NOW()),(50002,'Al Ain',3796,'00000',NOW()),
(50003,'Madinat Zayed',3796,'00000',NOW()),(50004,'Ruwais',3796,'00000',NOW()),
(50005,'Liwa',3796,'00000',NOW()),(50006,'Ghayathi',3796,'00000',NOW()),
(50007,'Al Dhafra',3796,'00000',NOW()),(50008,'Khalifa City',3796,'00000',NOW()),
(50009,'Mohammed Bin Zayed City',3796,'00000',NOW()),(50010,'Mussafah',3796,'00000',NOW()),
(50011,'Yas Island',3796,'00000',NOW()),(50012,'Saadiyat Island',3796,'00000',NOW()),
(50013,'Al Raha',3796,'00000',NOW()),(50014,'Bani Yas',3796,'00000',NOW()),
(50015,'Al Shamkha',3796,'00000',NOW()),(50016,'Al Bahya',3796,'00000',NOW()),
(50017,'Al Wathba',3796,'00000',NOW()),(50018,'Al Maqta',3796,'00000',NOW()),
(50019,'Al Reef',3796,'00000',NOW()),(50020,'Al Falah',3796,'00000',NOW()),
-- Ajman
(50031,'Ajman City',3797,'00000',NOW()),(50032,'Al Nuaimiya',3797,'00000',NOW()),
(50033,'Al Rashidiya',3797,'00000',NOW()),(50034,'Al Jurf',3797,'00000',NOW()),
(50035,'Al Rawda',3797,'00000',NOW()),(50036,'Al Mowaihat',3797,'00000',NOW()),
(50037,'Al Bustan',3797,'00000',NOW()),(50038,'Masfout',3797,'00000',NOW()),
(50039,'Manama',3797,'00000',NOW()),(50040,'Al Hamidiya',3797,'00000',NOW()),
-- Dubai
(50051,'Dubai City',3798,'00000',NOW()),(50052,'Deira',3798,'00000',NOW()),
(50053,'Bur Dubai',3798,'00000',NOW()),(50054,'Jebel Ali',3798,'00000',NOW()),
(50055,'Al Quoz',3798,'00000',NOW()),(50056,'Al Qusais',3798,'00000',NOW()),
(50057,'Al Nahda',3798,'00000',NOW()),(50058,'Al Karama',3798,'00000',NOW()),
(50059,'Satwa',3798,'00000',NOW()),(50060,'Jumeirah',3798,'00000',NOW()),
(50061,'Umm Suqeim',3798,'00000',NOW()),(50062,'Al Barsha',3798,'00000',NOW()),
(50063,'Dubai Marina',3798,'00000',NOW()),(50064,'JBR',3798,'00000',NOW()),
(50065,'Business Bay',3798,'00000',NOW()),(50066,'Downtown Dubai',3798,'00000',NOW()),
(50067,'DIFC',3798,'00000',NOW()),(50068,'Internet City',3798,'00000',NOW()),
(50069,'Media City',3798,'00000',NOW()),(50070,'Knowledge Village',3798,'00000',NOW()),
(50071,'Silicon Oasis',3798,'00000',NOW()),(50072,'International City',3798,'00000',NOW()),
(50073,'Mirdif',3798,'00000',NOW()),(50074,'Al Warqa',3798,'00000',NOW()),
(50075,'Festival City',3798,'00000',NOW()),(50076,'Al Garhoud',3798,'00000',NOW()),
(50077,'Oud Metha',3798,'00000',NOW()),(50078,'Al Jaddaf',3798,'00000',NOW()),
(50079,'Healthcare City',3798,'00000',NOW()),(50080,'Motor City',3798,'00000',NOW()),
(50081,'Sports City',3798,'00000',NOW()),(50082,'Arabian Ranches',3798,'00000',NOW()),
(50083,'Dubai Hills',3798,'00000',NOW()),(50084,'Al Furjan',3798,'00000',NOW()),
(50085,'Discovery Gardens',3798,'00000',NOW()),(50086,'JLT',3798,'00000',NOW()),
(50087,'Palm Jumeirah',3798,'00000',NOW()),(50088,'Al Sufouh',3798,'00000',NOW()),
(50089,'Al Mizhar',3798,'00000',NOW()),(50090,'Hatta',3798,'00000',NOW()),
-- Ras Al Khaimah
(50101,'Ras Al Khaimah City',3799,'00000',NOW()),(50102,'Al Nakheel',3799,'00000',NOW()),
(50103,'Al Hamra',3799,'00000',NOW()),(50104,'Al Marjan Island',3799,'00000',NOW()),
(50105,'Mina Al Arab',3799,'00000',NOW()),(50106,'Khuzam',3799,'00000',NOW()),
(50107,'Digdaga',3799,'00000',NOW()),(50108,'Al Jazirah Al Hamra',3799,'00000',NOW()),
(50109,'Rams',3799,'00000',NOW()),(50110,'Shaam',3799,'00000',NOW()),
(50111,'Ghalilah',3799,'00000',NOW()),(50112,'Khatt',3799,'00000',NOW()),
(50113,'Masafi',3799,'00000',NOW()),(50114,'Al Dhait',3799,'00000',NOW()),
-- Sharjah
(50121,'Sharjah City',3800,'00000',NOW()),(50122,'Al Majaz',3800,'00000',NOW()),
(50123,'Al Qasimia',3800,'00000',NOW()),(50124,'Al Nahda Sharjah',3800,'00000',NOW()),
(50125,'Al Taawun',3800,'00000',NOW()),(50126,'Al Khan',3800,'00000',NOW()),
(50127,'Al Mamzar',3800,'00000',NOW()),(50128,'Muwaileh',3800,'00000',NOW()),
(50129,'University City',3800,'00000',NOW()),(50130,'Al Rolla',3800,'00000',NOW()),
(50131,'Al Jubail',3800,'00000',NOW()),(50132,'Al Ghubaiba',3800,'00000',NOW()),
(50133,'Al Yarmook',3800,'00000',NOW()),(50134,'Industrial Area',3800,'00000',NOW()),
(50135,'Al Dhaid',3800,'00000',NOW()),(50136,'Khor Fakkan',3800,'00000',NOW()),
(50137,'Kalba',3800,'00000',NOW()),(50138,'Dibba Al Hisn',3800,'00000',NOW()),
(50139,'Mleiha',3800,'00000',NOW()),(50140,'Al Madam',3800,'00000',NOW()),
-- Umm Al Quwain
(50151,'Umm Al Quwain City',3802,'00000',NOW()),(50152,'Al Raas',3802,'00000',NOW()),
(50153,'Al Ramlah',3802,'00000',NOW()),(50154,'Falaj Al Mualla',3802,'00000',NOW()),
(50155,'Old Town UAQ',3802,'00000',NOW()),(50156,'Al Salamah',3802,'00000',NOW()),
(50157,'Green Belt',3802,'00000',NOW()),(50158,'Emirates Modern Industrial',3802,'00000',NOW()),
-- Fujairah
(50161,'Fujairah City',3803,'00000',NOW()),(50162,'Dibba Al Fujairah',3803,'00000',NOW()),
(50163,'Mirbah',3803,'00000',NOW()),(50164,'Qidfa',3803,'00000',NOW()),
(50165,'Sakamkam',3803,'00000',NOW()),(50166,'Al Faseel',3803,'00000',NOW()),
(50167,'Al Hail',3803,'00000',NOW()),(50168,'Al Gurfa',3803,'00000',NOW()),
(50169,'Masafi Fujairah',3803,'00000',NOW()),(50170,'Tawian',3803,'00000',NOW()),
(50171,'Port of Fujairah',3803,'00000',NOW()),(50172,'Al Bithnah',3803,'00000',NOW())
ON DUPLICATE KEY UPDATE name=VALUES(name), state_id=VALUES(state_id), pincode=VALUES(pincode);

INSERT INTO allstates (id, name, country_id) VALUES
(1,'Andaman and Nicobar Islands',101),(2,'Andhra Pradesh',101),(3,'Arunachal Pradesh',101),
(4,'Assam',101),(5,'Bihar',101),(6,'Chandigarh',101),(7,'Chhattisgarh',101),
(8,'Dadra and Nagar Haveli',101),(9,'Daman and Diu',101),(10,'Delhi',101),
(11,'Goa',101),(12,'Gujarat',101),(13,'Haryana',101),(14,'Himachal Pradesh',101),
(15,'Jammu and Kashmir',101),(16,'Jharkhand',101),(17,'Karnataka',101),(18,'Kerala',101),
(19,'Lakshadweep',101),(20,'Madhya Pradesh',101),(21,'Maharashtra',101),(22,'Manipur',101),
(23,'Meghalaya',101),(24,'Mizoram',101),(25,'Nagaland',101),(26,'Odisha',101),
(27,'Puducherry',101),(28,'Punjab',101),(29,'Rajasthan',101),(30,'Sikkim',101),
(31,'Tamil Nadu',101),(32,'Telangana',101),(33,'Tripura',101),(34,'Uttar Pradesh',101),
(35,'Uttarakhand',101),(36,'West Bengal',101)
ON DUPLICATE KEY UPDATE name=VALUES(name), country_id=VALUES(country_id);

INSERT INTO allcities (id, name, state_id, pincode, updated_at) VALUES
(706,'Delhi',10,'110001',NOW()),
(707,'New Delhi',10,'110001',NOW()),
(10001,'Rohini',10,'110085',NOW()),
(10002,'Dwarka',10,'110075',NOW()),
(10003,'Mumbai',21,'400001',NOW()),
(10004,'Pune',21,'411001',NOW()),
(10005,'Nagpur',21,'440001',NOW()),
(10006,'Bengaluru',17,'560001',NOW()),
(10007,'Mysuru',17,'570001',NOW()),
(10008,'Hyderabad',32,'500001',NOW()),
(10009,'Chennai',31,'600001',NOW()),
(10010,'Coimbatore',31,'641001',NOW()),
(10011,'Kolkata',36,'700001',NOW()),
(10012,'Ahmedabad',12,'380001',NOW()),
(10013,'Surat',12,'395001',NOW()),
(10014,'Jaipur',29,'302001',NOW()),
(10015,'Lucknow',34,'226001',NOW()),
(10016,'Kanpur',34,'208001',NOW()),
(10017,'Chandigarh',6,'160001',NOW()),
(10018,'Gurugram',13,'122001',NOW()),
(10019,'Noida',34,'201301',NOW()),
(10020,'Patna',5,'800001',NOW()),
(10021,'Bhopal',20,'462001',NOW()),
(10022,'Indore',20,'452001',NOW()),
(10023,'Kochi',18,'682001',NOW()),
(10024,'Thiruvananthapuram',18,'695001',NOW()),
(10025,'Guwahati',4,'781001',NOW()),
(10026,'Bhubaneswar',26,'751001',NOW()),
(10027,'Visakhapatnam',2,'530001',NOW()),
(10028,'Ranchi',16,'834001',NOW())
ON DUPLICATE KEY UPDATE name=VALUES(name), state_id=VALUES(state_id), pincode=VALUES(pincode);

UPDATE stores SET country_id=101, state_id=10, city_id=707, updated_at=NOW() WHERE id=1;

-- Register terms (missing rows → 500 on /register and /user/term/settings)
INSERT INTO terms_settings (`key`, title, description, created_at, updated_at)
SELECT 'user-register-term', 'Terms and Conditions',
  '<p>By creating an account on Global NextGen Medical Science you agree to our terms of use, privacy policy, and applicable Indian laws.</p>',
  NOW(), NOW()
FROM DUAL
WHERE NOT EXISTS (SELECT 1 FROM terms_settings WHERE `key`='user-register-term');

INSERT INTO terms_settings (`key`, title, description, created_at, updated_at)
SELECT 'seller-register-term', 'Seller Terms and Conditions',
  '<p>By applying as a seller on Global NextGen Medical Science you agree to our seller terms and marketplace policies.</p>',
  NOW(), NOW()
FROM DUAL
WHERE NOT EXISTS (SELECT 1 FROM terms_settings WHERE `key`='seller-register-term');

-- ========== WIDGET / WHATSAPP (fixes /admin/widget/settings 500: status on null) ==========
INSERT INTO whatsapp_settings (phone_no, position, size, headerTitle, popupMessage, headerColor, status, created_at, updated_at)
SELECT '', 'right', '60px', 'Chat with us', 'Hey there ! how can we help you?', '#128C7E', '0', NOW(), NOW()
FROM DUAL
WHERE NOT EXISTS (SELECT 1 FROM whatsapp_settings LIMIT 1);

INSERT INTO front_cats (id, name, status, created_at, updated_at)
SELECT 1, '1,2,3,4,5', '1', NOW(), NOW()
FROM DUAL
WHERE NOT EXISTS (SELECT 1 FROM front_cats LIMIT 1);

-- Footer Contact was absolute localhost
UPDATE footer_menus SET url='/contact-us' WHERE id=6 AND (url LIKE '%localhost%' OR url LIKE '%127.0.0.1%' OR url IS NULL OR url='');

-- Footer copyright Terms link expects this slug
UPDATE pages SET slug='terms-conditions' WHERE slug='terms-and-condition';

-- ========== SHIPPINGS (fixes billingaddress 500: whole_order on null) ==========
INSERT INTO shippings (id, name, price, free, login, default_status, created_at, updated_at, whole_order) VALUES
(1, 'Free Shipping', NULL, NULL, '1', '0', NULL, NULL, 0),
(2, 'Flat Rate', 12, NULL, '1', '0', NULL, NULL, 0),
(3, 'Shipping Price', NULL, NULL, '1', '1', NULL, NULL, 0),
(4, 'Local Pickup', 50, NULL, '1', '0', NULL, NULL, 0),
(5, 'UPS Shipping', 5000, NULL, '1', '0', NULL, NULL, 0)
ON DUPLICATE KEY UPDATE
  name=VALUES(name),
  price=VALUES(price),
  login=VALUES(login),
  default_status=VALUES(default_status),
  whole_order=VALUES(whole_order);

-- Ensure at least one default shipping exists
UPDATE shippings SET default_status='1' WHERE id=3;
UPDATE shippings SET default_status='0' WHERE id<>3 AND default_status='1';

-- ========== INVOICES (fixes COD 500: cod_prefix on null) ==========
INSERT INTO invoices (id, order_prefix, prefix, postfix, created_at, updated_at, seal, inv_start, cod_prefix, cod_postfix, terms, sign, user_id)
SELECT 1, 'ORD', 'INV', '', NOW(), NOW(), NULL, '1001', 'COD', '', 'Thank you for your order.', NULL, 1
FROM DUAL
WHERE NOT EXISTS (SELECT 1 FROM invoices LIMIT 1);

UPDATE invoices SET
  order_prefix = IFNULL(NULLIF(order_prefix,''), 'ORD'),
  prefix = IFNULL(NULLIF(prefix,''), 'INV'),
  inv_start = IFNULL(NULLIF(inv_start,''), '1001'),
  cod_prefix = IFNULL(NULLIF(cod_prefix,''), 'COD'),
  cod_postfix = IFNULL(cod_postfix, ''),
  user_id = IFNULL(user_id, 1)
WHERE id = (SELECT id FROM (SELECT MIN(id) AS id FROM invoices) t);

-- ========== SHIPPING WEIGHTS (weight-based shipping calc) ==========
INSERT INTO shipping_weights (
  id, vender_id,
  weight_from_0, weight_to_0, weight_price_0, per_oq_0,
  weight_from_1, weight_to_1, weight_price_1, per_oq_1,
  weight_from_2, weight_to_2, weight_price_2, per_oq_2,
  weight_from_3, weight_to_3, weight_price_3, per_oq_3,
  weight_from_4, weight_price_4, per_oq_4,
  created_at, updated_at
)
SELECT
  1, 1,
  '0', '10', '10', 'po',
  '21', '40', '50', 'po',
  '41', '60', '30', 'po',
  '61', '80', '40', 'pq',
  '81', '40', 'pq',
  NULL, NOW()
FROM DUAL
WHERE NOT EXISTS (SELECT 1 FROM shipping_weights LIMIT 1);

-- ========== FAQs (/faq page — Admin → FAQ, status=1) ==========
-- que/ans are JSON (Spatie translatable): {"en":"..."}
INSERT INTO faqs (id, que, ans, status, created_at, updated_at) VALUES
(1,
 '{"en":"What products does Global NextGen Medical Sciences supply?"}',
 '{"en":"We supply rapid diagnostic test kits, laboratory analyzers, diabetes care products, hematology consumables, and related hospital/lab supplies for clinics, hospitals, and diagnostic centres across India."}',
 '1', NOW(), NOW()),
(2,
 '{"en":"Do you deliver across India?"}',
 '{"en":"Yes. We ship across India. Delivery timelines depend on your location and product availability. You can track your order from your account after checkout."}',
 '1', NOW(), NOW()),
(3,
 '{"en":"How can I place an order?"}',
 '{"en":"Browse the Shop, add products to your cart, then complete checkout with your shipping address and preferred payment method (including COD where available). For bulk or institutional orders, contact our support team."}',
 '1', NOW(), NOW()),
(4,
 '{"en":"What is your return or replacement policy?"}',
 '{"en":"Eligible products may be replaced if they arrive damaged or incorrect, subject to our Return Policy. Please report issues promptly with order details and photos so we can assist quickly."}',
 '1', NOW(), NOW()),
(5,
 '{"en":"How do I contact customer support?"}',
 '{"en":"Use the Contact Us page, call the number listed on the website, or email our support team. We are available to help with product queries, orders, and delivery support."}',
 '1', NOW(), NOW())
ON DUPLICATE KEY UPDATE
  que=VALUES(que),
  ans=VALUES(ans),
  status=VALUES(status),
  updated_at=VALUES(updated_at);

-- auth_log columns (if still missing on some envs)
-- Ignore error if already exists
-- ALTER TABLE auth_log ADD COLUMN platform VARCHAR(125) NULL AFTER ip_address;
-- ALTER TABLE auth_log ADD COLUMN browser VARCHAR(125) NULL AFTER platform;
