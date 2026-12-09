-- VR Forever India Pvt. Ltd. — Seed Data
SET NAMES utf8mb4;

-- Default Super Admin (Email: admin@vrforever.in | Password: Admin@123)
INSERT INTO `admins` (`name`, `email`, `password`, `role`, `status`, `must_change_password`) VALUES
('Akhilesh Narayan', 'admin@vrforever.in', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'super_admin', 1, 1);

-- Default Site Settings
INSERT INTO `settings` (`setting_key`, `setting_value`) VALUES
('company_name', 'VR Forever India Pvt. Ltd.'),
('tagline', 'Adding Smiles to Life — Healthcare & Wellness'),
('logo', 'assets/images/logo.png'),
('favicon', 'assets/images/favicon.png'),
('email', 'info@vrforever.in'),
('notification_email', 'admin@vrforever.in'),
('phone', '+91 98765 43210'),
('phone_alt', '+91 11 2345 6789'),
('whatsapp', '919876543210'),
('address', 'Corporate Office: Plot 45, Sector 18, Institutional Area, New Delhi - 110075, India'),
('facebook_url', 'https://facebook.com/vrforeverindia'),
('instagram_url', 'https://instagram.com/vrforeverindia'),
('linkedin_url', 'https://linkedin.com/company/vrforeverindia'),
('youtube_url', 'https://youtube.com/@vrforeverindia'),
('map_embed', 'https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d224345.83923192776!2d77.06889754725782!3d28.52758200617607!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x390cfd5b347eb62d%3A0x52c2b7494e204dce!2sNew%20Delhi%2C%20Delhi!5e0!3m2!1sen!2sin!4v1700000000000!5m2!1sen!2sin'),
('footer_text', 'VR Forever India Pvt. Ltd. is committed to delivering science-backed, natural healthcare, nutrition, and wellness solutions across India.'),
('meta_title', 'VR Forever India Pvt. Ltd. | Healthcare & Wellness Products'),
('meta_description', 'Trusted Indian healthcare & wellness company offering Nutrition, Homecare, Skin Care, Child Care, Sexual Wellness & Cosmetic products. Become a distributor today.');

-- Home Slides (3 Slides)
INSERT INTO `home_slides` (`title_en`, `title_hi`, `subtitle_en`, `subtitle_hi`, `cta_text_en`, `cta_text_hi`, `cta_link`, `sort_order`, `status`) VALUES
('Adding Smiles to Life Through Natural Wellness', 'प्राकृतिक स्वास्थ्य के माध्यम से जीवन में मुस्कान जोड़ना', 'Discover GMP-certified Nutrition, Skin Care, Homecare, and Family Wellness formulations crafted for modern India.', 'आधुनिक भारत के लिए निर्मित जीएमपी-प्रमाणित पोषण, त्वचा देखभाल और पारिवारिक कल्याण उत्पाद।', 'Explore Products', 'उत्पाद देखें', 'products.php', 1, 1),
('Partner With India\'s Fastest Growing Wellness Network', 'भारत के सबसे तेजी से बढ़ते वेलनेस नेटवर्क से जुड़ें', 'High-margin distributor & franchise opportunities across all 28 states with dedicated marketing support.', 'सभी 28 राज्यों में समर्पित मार्केटिंग सहायता के साथ उच्च-मार्जिन डिस्ट्रीब्यूटर अवसर।', 'Become a Distributor', 'डिस्ट्रीब्यूटर बनें', 'distributor.php', 2, 1),
('Pure Ingredients. Proven Science. Trusted Quality.', 'शुद्ध सामग्री। प्रमाणित विज्ञान। विश्वसनीय गुणवत्ता।', 'Every VR Forever product undergoes rigorous quality testing for safety, efficacy, and everyday family care.', 'प्रत्येक वीआर फॉरएवर उत्पाद सुरक्षा और प्रभावशीलता के लिए कठोर गुणवत्ता परीक्षण से गुजरता है।', 'About Our Quality', 'हमारी गुणवत्ता जानें', 'about.php', 3, 1);

-- Home Sections
INSERT INTO `home_sections` (`section_type`, `icon`, `stat_value`, `title_en`, `title_hi`, `description_en`, `description_hi`, `sort_order`) VALUES
('vision_mission', 'shield-check', NULL, 'Our Vision', 'हमारा दृष्टिकोण', 'To make preventive healthcare and daily wellness accessible and affordable for every Indian household.', 'प्रत्येक भारतीय परिवार के लिए निवारक स्वास्थ्य देखभाल को सुलभ और किफायती बनाना।', 1),
('vision_mission', 'heart-pulse', NULL, 'Our Mission', 'हमारा मिशन', 'Delivering pure, research-driven nutrition and personal care products while empowering local entrepreneurs.', 'शुद्ध, अनुसंधान-आधारित पोषण और व्यक्तिगत देखभाल उत्पाद प्रदान करना।', 2),
('vision_mission', 'award', NULL, 'Quality First', 'गुणवत्ता सर्वोपरि', 'ISO & GMP aligned manufacturing with zero compromise on ingredient purity and safety standards.', 'सामग्री की शुद्धता और सुरक्षा मानकों पर शून्य समझौते के साथ विनिर्माण।', 3),
('counter', 'calendar', '10+', 'Years of Excellence', 'उत्कृष्टता के वर्ष', 'Trusted healthcare formulation experience', 'विश्वसनीय स्वास्थ्य देखभाल अनुभव', 1),
('counter', 'package', '50+', 'Wellness Products', 'वेलनेस उत्पाद', 'Across 6 specialized care categories', '6 विशेष श्रेणियों में', 2),
('counter', 'users', '500+', 'Active Distributors', 'सक्रिय डिस्ट्रीब्यूटर्स', 'Growing pan-India partner network', 'पूरे भारत में बढ़ता नेटवर्क', 3),
('counter', 'map-pin', '22+', 'States Covered', 'राज्य कवर किए गए', 'Delivering wellness nationwide', 'देश भर में सेवाएं', 4),
('why_choose_us', 'leaf', NULL, '100% Authentic Formulations', '100% प्रामाणिक फॉर्मूलेशन', 'Carefully sourced botanical extracts and clinically validated nutrients.', 'सावधानीपूर्वक प्राप्त वानस्पतिक अर्क और पोषक तत्व।', 1),
('why_choose_us', 'flask', NULL, 'Lab Tested & Certified', 'लैब परीक्षित और प्रमाणित', 'Multi-stage quality checks from raw material to final packaging.', 'कच्चे माल से अंतिम पैकेजिंग तक बहु-स्तरीय गुणवत्ता जांच।', 2),
('why_choose_us', 'truck', NULL, 'Pan-India Supply Chain', 'पैन-इंडिया सप्लाई चेन', 'Fast, reliable dispatch to distributors and retail partners.', 'डिस्ट्रीब्यूटर्स को तेज और विश्वसनीय डिलीवरी।', 3),
('why_choose_us', 'handshake', NULL, 'Dedicated Partner Support', 'समर्पित पार्टनर सहायता', 'Training, promotional material, and transparent business policies.', 'प्रशिक्षण, प्रचार सामग्री और पारदर्शी व्यावसायिक नीतियां।', 4);

-- Pages (About, Privacy, Terms)
INSERT INTO `pages` (`slug`, `title_en`, `title_hi`, `content_en`, `content_hi`, `extra_json`, `meta_title`, `meta_description`) VALUES
('about', 'About VR Forever India Pvt. Ltd.', 'वीआर फॉरएवर इंडिया प्रा. लि. के बारे में',
'<p><strong>VR Forever India Pvt. Ltd.</strong> is a premier Indian Healthcare & Wellness company dedicated to enriching lives through safe, effective, and science-backed everyday products. Headquartered in New Delhi, we operate across six core wellness verticals: Nutrition, Homecare, Skin Care, Child Care, Sexual Wellness, and Cosmetics.</p><p>Our formulations combine traditional Indian botanical wisdom with modern nutritional science, manufactured in ISO and GMP-compliant facilities.</p>',
'<p><strong>वीआर फॉरएवर इंडिया प्रा. लि.</strong> एक प्रमुख भारतीय हेल्थकेयर और वेलनेस कंपनी है जो सुरक्षित, प्रभावी और विज्ञान-आधारित दैनिक उत्पादों के माध्यम से जीवन को समृद्ध बनाने के लिए समर्पित है।</p>',
'{"vision":"To be India\'s most trusted household wellness brand empowering healthier families.","mission":"To deliver high-quality, affordable healthcare & personal care products with ethical distribution.","values":"Integrity, Quality Assurance, Customer Care, Innovation, and Sustainable Growth.","quality":"All products are manufactured in GMP-certified facilities with strict batch-level quality control."}',
'About Us | VR Forever India Pvt. Ltd.', 'Learn about VR Forever India Pvt. Ltd., our vision, mission, core values, and quality standards.'),
('privacy-policy', 'Privacy Policy', 'गोपनीयता नीति',
'<p>VR Forever India Pvt. Ltd. respects your privacy and is committed to protecting personal information you share with us through our website forms, distributor applications, and career submissions. We do not sell or rent your personal data to third parties.</p>',
'<p>वीआर फॉरएवर इंडिया प्रा. लि. आपकी गोपनीयता का सम्मान करती है और हमारी वेबसाइट पर साझा की गई व्यक्तिगत जानकारी की सुरक्षा के लिए प्रतिबद्ध है।</p>',
NULL, 'Privacy Policy | VR Forever India Pvt. Ltd.', 'Privacy Policy of VR Forever India Pvt. Ltd.'),
('terms-and-conditions', 'Terms & Conditions', 'नियम एवं शर्तें',
'<p>By accessing and using the VR Forever India Pvt. Ltd. website, you agree to comply with these terms and conditions. All product information is for general wellness awareness and does not replace professional medical advice.</p>',
'<p>वीआर फॉरएवर इंडिया प्रा. लि. की वेबसाइट का उपयोग करके, आप इन नियमों और शर्तों का पालन करने के लिए सहमत होते हैं।</p>',
NULL, 'Terms & Conditions | VR Forever India Pvt. Ltd.', 'Terms and Conditions of VR Forever India Pvt. Ltd.');

-- Leadership (4 Members)
INSERT INTO `leadership` (`name`, `designation_en`, `designation_hi`, `bio_en`, `bio_hi`, `sort_order`, `status`) VALUES
('Mr. Akhilesh Narayan', 'Founder & Managing Director', 'संस्थापक और प्रबंध निदेशक', 'With over 15 years of leadership in Indian healthcare and FMCG distribution, Mr. Akhilesh Narayan founded VR Forever India Pvt. Ltd. with a mission to bring world-class wellness products to every Indian home.', 'भारतीय स्वास्थ्य सेवा और एफएमसीजी वितरण में 15 से अधिक वर्षों के अनुभव के साथ, श्री अखिलेश नारायण ने वीआर फॉरएवर इंडिया प्रा. लि. की स्थापना की।', 1, 1),
('Dr. Meera Sharma', 'Head of R&D and Quality Assurance', 'अनुसंधान एवं गुणवत्ता प्रमुख', 'Ph.D. in Pharmaceutical Sciences with deep expertise in nutraceuticals, herbal extracts, and GMP quality compliance.', 'फार्मास्युटिकल साइंसेज में पीएचडी, न्यूट्रास्यूटिकल्स और जीएमपी गुणवत्ता अनुपालन में विशेषज्ञता।', 2, 1),
('Mr. Rajesh Verma', 'Director — Sales & Distribution', 'निदेशक — बिक्री एवं वितरण', 'Spearheading pan-India distributor expansion, channel partner training, and regional market growth across 22+ states.', '22 से अधिक राज्यों में पैन-इंडिया डिस्ट्रीब्यूटर विस्तार और क्षेत्रीय बाजार विकास का नेतृत्व।', 3, 1),
('Ms. Ananya Sen', 'Head of Marketing & Brand Strategy', 'मार्केटिंग एवं ब्रांड रणनीति प्रमुख', 'Driving digital presence, multilingual customer outreach, and healthcare awareness campaigns nationwide.', 'डिजिटल उपस्थिति और राष्ट्रव्यापी स्वास्थ्य जागरूकता अभियानों का संचालन।', 4, 1);

-- 6 Product Categories
INSERT INTO `categories` (`slug`, `name_en`, `name_hi`, `description_en`, `description_hi`, `is_adult`, `sort_order`, `status`) VALUES
('nutrition', 'Nutrition', 'पोषण (न्यूट्रिशन)', 'Daily multivitamins, fruit extracts, immunity boosters, and dietary supplements.', 'दैनिक मल्टीविटामिन, फलों के अर्क और इम्युनिटी बूस्टर।', 0, 1, 1),
('homecare', 'Homecare', 'होमकेयर', 'Eco-friendly, safe, and effective home hygiene and surface care solutions.', 'पर्यावरण के अनुकूल और सुरक्षित घरेलू स्वच्छता उत्पाद।', 0, 2, 1),
('skin-care', 'Skin Care', 'त्वचा देखभाल (स्किन केयर)', 'Nourishing creams, serums, and herbal cleansers for radiant, healthy skin.', 'चमकदार और स्वस्थ त्वचा के लिए पोषक क्रीम और हर्बल क्लींजर।', 0, 3, 1),
('child-care', 'Child Care', 'शिशु देखभाल (चाइल्ड केयर)', 'Gentle, pediatrician-conscious nutrition and care essentials for growing children.', 'बढ़ते बच्चों के लिए कोमल और सुरक्षित पोषण एवं देखभाल उत्पाद।', 0, 4, 1),
('sexual-wellness', 'Sexual Wellness', 'यौन स्वास्थ्य (सेक्शुअल वेलनेस)', 'Discreet, natural vitality and reproductive wellness formulations for adults (18+).', 'वयस्कों (18+) के लिए प्राकृतिक और सुरक्षित वेलनेस उत्पाद।', 1, 5, 1),
('cosmetic', 'Cosmetic', 'कॉस्मेटिक', 'Dermatologically tested everyday beauty and personal grooming essentials.', 'त्वचा विशेषज्ञ द्वारा परीक्षित दैनिक सौंदर्य उत्पाद।', 0, 6, 1);

-- 12 Sample Products (2 per category)
INSERT INTO `products` (`category_id`, `slug`, `name_en`, `name_hi`, `short_desc_en`, `description_en`, `benefits_en`, `usage_en`, `main_image`, `is_featured`, `status`) VALUES
(1, 'fruton-multi-fruit-capsules', 'Fruton Multi Fruit Capsules', 'फ्रूटन मल्टी फ्रूट कैप्सूल', 'Made from 16 natural fruit extracts. Zero preservatives, no added sugar. 60 Capsules.', 'Fruton Multi Fruit Capsules deliver your daily dose of wellness with a rich blend of 16 natural fruit extracts packed with antioxidants, vitamins, and minerals.', 'Boosts Immunity\nSupports Skin Health\nImproves Vitality\nRich in Antioxidants', 'Take 1-2 capsules daily with lukewarm water after meals, or as directed by a healthcare professional.', 'uploads/products/fruton.jpg', 1, 1),
(1, 'vr-immuno-gold-tablets', 'VR Immuno Gold Tablets', 'वीआर इम्यूनो गोल्ड टैबलेट', 'Giloy, Ashwagandha, Tulsi & Vitamin C immunity support formula.', 'A synergistic herbal and vitamin blend designed to strengthen natural defense mechanisms year-round.', 'Enhances respiratory wellness\nReduces fatigue\nSupports seasonal immunity', '1 tablet twice daily after food.', NULL, 1, 1),
(2, 'vr-pine-disinfectant-cleaner', 'VR Pine Disinfectant Floor Cleaner', 'वीआर पाइन फ्लोर क्लीनर', '99.9% germ protection with refreshing natural pine fragrance.', 'Concentrated disinfectant formula safe for marble, tiles, and granite surfaces.', 'Kills 99.9% household germs\nLeaves fresh pine aroma\nNon-corrosive formula', 'Mix 20ml in half a bucket of water for mopping.', NULL, 1, 1),
(2, 'vr-herbal-dishwash-gel', 'VR Herbal Dishwash Gel', 'वीआर हर्बल डिशवॉश जेल', 'Lemon & Neem power that cuts tough grease gently on hands.', 'Plant-based dishwashing gel that removes stubborn oil without leaving chemical residue.', 'Tough on grease, soft on hands\nZero harsh phosphates\nRefreshing citrus scent', 'Dilute a few drops in water and scrub utensils.', NULL, 0, 1),
(3, 'vr-aloe-saffron-glow-cream', 'VR Aloe & Saffron Glow Cream', 'वीआर एलो और केसर ग्लो क्रीम', 'Deep hydration with Kashmiri Saffron and pure Aloe Vera.', 'Lightweight daily moisturizer that brightens dull skin and protects against dryness.', 'Even skin tone\nNon-greasy hydration\nParaben-free formula', 'Apply gently on cleansed face and neck twice daily.', NULL, 1, 1),
(3, 'vr-neem-tulsi-face-wash', 'VR Neem & Tulsi Face Wash', 'वीआर नीम और तुलसी फेस वॉश', 'Purifying herbal cleanser for acne-prone and oily skin.', 'Soap-free gel cleanser enriched with Neem and Tulsi extracts to unclog pores.', 'Controls excess oil\nPrevents breakouts\nGentle daily cleansing', 'Massage onto wet face for 30 seconds and rinse.', NULL, 0, 1),
(4, 'vr-kids-choco-nutrition', 'VR Kids Choco Nutrition', 'वीआर किड्स चोको न्यूट्रिशन', 'Delicious chocolate health drink with DHA, Calcium & 23 Vitamins.', 'Specially formulated for growing children aged 2-12 to support bone strength and brain development.', 'Supports height & bone growth\nBoosts concentration\nNo artificial colours', 'Mix 2 scoops in a glass of warm or cold milk daily.', NULL, 1, 1),
(4, 'vr-baby-gentle-massage-oil', 'VR Baby Gentle Massage Oil', 'वीआर बेबी जेंटल मसाज ऑयल', 'Almond, Olive & Vitamin E nourishing oil for baby skin.', 'Hypoallergenic, mineral-oil-free massage oil for soft and healthy baby skin.', 'Strengthens baby skin barrier\nDeeply moisturizing\nDermatologically tested', 'Warm a few drops in palms and massage gently.', NULL, 0, 1),
(5, 'vr-vital-men-capsules', 'VR Vital Men Capsules', 'वीआर वाइटल मेन कैप्सूल', 'Ayurvedic stamina & vitality blend with Shilajit, Ashwagandha & Safed Musli.', 'Discreetly formulated herbal supplement to support energy, endurance, and male wellness.', 'Supports natural stamina\nReduces stress & fatigue\n100% herbal extracts', '1 capsule at bedtime with warm milk or water.', NULL, 0, 1),
(5, 'vr-intimacare-hygiene-wash', 'VR IntimaCare Hygiene Wash', 'वीआर इंटिमाकेयर हाइजीन वॉश', 'pH-balanced 3.5 gentle intimate wash with Tea Tree & Lactic Acid.', 'Soap-free daily intimate hygiene wash formulated for comfort, freshness, and pH balance.', 'Maintains natural pH 3.5\nPrevents odour & irritation\nGynaecologist-conscious formula', 'Use a small amount externally during bath and rinse.', NULL, 0, 1),
(6, 'vr-silk-matte-compact', 'VR Silk Matte Compact Powder', 'वीआर सिल्क मैट कॉम्पैक्ट पाउडर', 'SPF 15 oil-control compact for a natural, flawless finish.', 'Ultra-fine micro-milled powder that blends effortlessly for all-day freshness.', 'Long-lasting matte finish\nBuilt-in SPF 15\nSuitable for Indian skin tones', 'Dab gently over face and neck using the applicator puff.', NULL, 1, 1),
(6, 'vr-herbal-kajal-stick', 'VR Herbal Kajal Stick', 'वीआर हर्बल काजल स्टिक', 'Smudge-proof, waterproof kajal enriched with Castor Oil & Camphor.', 'Intense jet-black kajal that soothes eyes while delivering bold definition.', '12-hour smudge-proof wear\nEnriched with natural oils\nSafe for sensitive eyes', 'Glide smoothly along the waterline.', NULL, 0, 1);

-- Sample Product Specs for Fruton
INSERT INTO `product_specs` (`product_id`, `spec_key_en`, `spec_val_en`, `sort_order`) VALUES
(1, 'Pack Size', '60 Capsules', 1),
(1, 'Key Ingredients', '16 Natural Fruit Extracts (Pomegranate, Kiwi, Orange, Grapes, Apple, etc.)', 2),
(1, 'Preservatives', 'Zero Preservatives, No Added Sugar', 3),
(1, 'Form', 'Vegetarian Capsules', 4),
(1, 'Shelf Life', '24 Months from Mfg. Date', 5);

-- 3 Sample Jobs
INSERT INTO `jobs` (`slug`, `title_en`, `title_hi`, `department`, `location`, `job_type`, `experience`, `qualification`, `description_en`, `last_date`, `status`) VALUES
('area-sales-manager-north', 'Area Sales Manager (Healthcare & Wellness)', 'एरिया सेल्स मैनेजर', 'Sales & Distribution', 'New Delhi / NCR', 'Full-Time', '3-5 Years', 'Graduate / MBA in Marketing', '<p>Manage distributor network, achieve monthly territory targets, and onboard new retail & franchise partners across North India.</p>', DATE_ADD(CURDATE(), INTERVAL 45 DAY), 1),
('quality-control-executive', 'Quality Control Executive', 'क्वालिटी कंट्रोल एग्जीक्यूटिव', 'Quality Assurance', 'Baddi / Haridwar', 'Full-Time', '2-4 Years', 'B.Pharm / M.Sc Chemistry', '<p>Conduct raw material and finished goods testing, maintain GMP documentation, and ensure batch compliance.</p>', DATE_ADD(CURDATE(), INTERVAL 30 DAY), 1),
('digital-marketing-specialist', 'Digital Marketing Specialist', 'डिजिटल मार्केटिंग विशेषज्ञ', 'Marketing', 'New Delhi (Hybrid)', 'Full-Time', '2-3 Years', 'Any Graduate with Digital Marketing Certification', '<p>Plan and execute SEO, social media campaigns, and lead generation funnels for VR Forever wellness products.</p>', DATE_ADD(CURDATE(), INTERVAL 60 DAY), 1);

-- Distributor Content
INSERT INTO `distributor_content` (`content_type`, `title_en`, `description_en`, `sort_order`) VALUES
('benefit', 'Attractive Profit Margins', 'Industry-leading distributor margins and volume-based quarterly incentives.', 1),
('benefit', 'Monopoly / Territory Rights', 'Dedicated district-level distribution rights to protect your business growth.', 2),
('benefit', 'Marketing & Training Support', 'Free product catalogues, banners, sample kits, and sales training.', 3),
('eligibility', 'Valid Business Registration', 'Proprietorship, Partnership, or Pvt. Ltd. firm with GST / Drug / FSSAI license as applicable.', 1),
('eligibility', 'Storage & Infrastructure', 'Minimum 200-400 sq. ft. clean, dry storage space for wellness inventory.', 2),
('step', '1. Submit Online Application', 'Fill out the Distributor Inquiry form with your firm and territory details.', 1),
('step', '2. Verification & Discussion', 'Our regional sales team reviews your profile and connects within 48 hours.', 2),
('step', '3. Agreement & Stock Dispatch', 'Complete onboarding formalities and receive your initial product stock.', 3),
('faq', 'What is the minimum investment required?', 'Investment depends on your territory size (District vs. State). Our team will share exact slabs upon inquiry.', 1),
('faq', 'Do you provide credit or promotional material?', 'Yes, we provide launch promotional kits, brochures, and dedicated sales support.', 2);
