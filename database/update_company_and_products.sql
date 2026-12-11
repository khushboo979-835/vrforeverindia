-- Update About Us, Vision, Mission, Ethics, Quality Control, CSR (VR Forever India Pvt. Ltd.)
-- and Add/Update Products: Hair Tone, Re-trim+, Fruton
SET NAMES utf8mb4;

UPDATE `pages`
SET
  `title_en` = 'About VR Forever India Pvt. Ltd.',
  `content_en` = '<p><strong>World Health Organisation (WHO)</strong> resolves that health is more than the absence of disease; it is a state of optimal wellbeing (physical, mental and social wellbeing).</p><p>Inspired by the WHO resolution, <strong>VR Forever India Pvt. Ltd.</strong> was established with a thought that one should grow up both in body and wisdom. The company is not merely an organization but a brand communicator for assisting society in achieving optimal wellbeing, i.e., developed <em>"TAN-MAN-DHAN"</em>.</p><p><strong>VR Forever India Pvt. Ltd.</strong> is a fully orchestrated, knowledge-based and technology-driven innovative company. We are instrumental in providing all niche life sciences products in Pharmaceutical, Nutraceuticals, Ayurvedic, Herbal, Food, Beauty and Personal Care by world-class scheduled compliance manufacturing units accredited with <strong>ISO &amp; WHO-GMP</strong> certifications, thus enhancing the capability and productivity performances of our customers and Business Associates around the world.</p><h3>Our Aim</h3><p><strong>Growing Body With Wisdom</strong></p><h3>Our Ethics</h3><p>Being a company adhering to social responsibility, VR Forever India Pvt. Ltd. is looking forward to building a relationship with our users, consumers, clients, and business associates on the basis of connect, commitment and communication with trust.</p><h3>Corporate Social Responsibility (CSR)</h3><p>VR Forever India Pvt. Ltd. is committed to social responsibility and considers Human and Social Development an integral part of our working process, aiming to make a difference in people''s lives through our CSR programs:</p><ul><li><strong>FAM (Fight Against Malnutrition)</strong></li><li><strong>Grahak Kal Ke, Chalo Samhal Ke</strong></li></ul>',
  `extra_json` = '{"vision":"To be a key global Life Sciences company working to develop and ensure availability and accessibility of safe and effective preventive and curative solutions, food, beauty and personal care products for external and internal wellbeing. Core values: Charity, Quality, User Satisfaction, Social Responsibility and Cost Effectiveness.","mission":"We work with partners to identify potential new wellness solutions, increasing focus on ethics, innovative research, unmatched quality, and service through affordable and accessible healthcare. We strive to stand as a catalyst in the life sciences field by fostering higher standards of health with growing body with wisdom.","values":"Charity, Quality, User Satisfaction, Social Responsibility, and Cost Effectiveness.","quality":"At VR Forever India Pvt. Ltd., quality supersedes all other considerations. We constantly keep a vigilant eye on and verify every phase of manufacturing right from inception to final packing to ensure the best quality products."}'
WHERE `slug` = 'about';

-- Add Re-trim+ (Nutrition, category_id = 1)
INSERT INTO `products` (`category_id`, `slug`, `name_en`, `name_hi`, `short_desc_en`, `description_en`, `benefits_en`, `usage_en`, `main_image`, `is_featured`, `status`)
VALUES
(1, 're-trim-plus-capsules', 'Re-trim+ Advanced Fat Burner & Body Shaping', 'री-ट्रिम+ एडवांस्ड फैट बर्नर', '100% Natural Ayurvedic Proprietary Medicine. Maintains body weight, reduces excess fat, boosts metabolism & energy. 60 Capsules.', 'Re-trim+ is an Ayurvedic Proprietary Medicine crafted from certified natural herbs with no side effects. It helps regulate appetite, boost metabolism, and support healthy body shaping.', 'Maintains Body Weight\nReduces Excess Fat\nBoosts Metabolism & Energy\nRegulates Appetite\n100% Natural, No Side Effects', 'Take 1-2 capsules daily with lukewarm water before meals, or as directed by a physician.', 'uploads/products/re-trim.jpg', 1, 1)
ON DUPLICATE KEY UPDATE
  `name_en` = VALUES(`name_en`),
  `short_desc_en` = VALUES(`short_desc_en`),
  `description_en` = VALUES(`description_en`),
  `benefits_en` = VALUES(`benefits_en`),
  `main_image` = VALUES(`main_image`),
  `is_featured` = 1;

-- Add Hair Tone Hair Gloss Spray (Skin Care, category_id = 3)
INSERT INTO `products` (`category_id`, `slug`, `name_en`, `name_hi`, `short_desc_en`, `description_en`, `benefits_en`, `usage_en`, `main_image`, `is_featured`, `status`)
VALUES
(3, 'hair-tone-hair-gloss-spray', 'Hair Tone — Hair Gloss Spray (DHT Blocker)', 'हेयर टोन — हेयर ग्लॉस स्प्रे', 'Stronger roots, visible growth, reduces hair loss. Enriched with Bhringaraj, Manjistha, Amla & Jatamansi. 100 ml.', 'Hair Tone Hair Gloss Spray is a non-sticky, mineral-oil-free, non-toxic, FDA-approved DHT blocker formula suitable for men and women of all hair types.', 'Stronger Roots & Visible Growth\nReduces Hair Loss (DHT Blocker)\nMineral Oil Free & Non-Sticky\nNon-Toxic & FDA Approved\nFor Men & Women — All Hair Types', 'Spray directly onto scalp and hair roots, massage gently. Leave on.', 'uploads/products/hair-tone.jpg', 1, 1)
ON DUPLICATE KEY UPDATE
  `name_en` = VALUES(`name_en`),
  `short_desc_en` = VALUES(`short_desc_en`),
  `description_en` = VALUES(`description_en`),
  `benefits_en` = VALUES(`benefits_en`),
  `main_image` = VALUES(`main_image`),
  `is_featured` = 1;
