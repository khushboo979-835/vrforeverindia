-- Keep ONLY the 3 real VR Forever products (Fruton, Hair Tone, Re-trim+)
SET NAMES utf8mb4;
DELETE FROM `products`
WHERE `slug` NOT IN (
  'fruton-multi-fruit-capsules',
  'hair-tone-hair-gloss-spray',
  're-trim-plus-capsules'
);
