-- =====================================================================
--  Green KSA – database schema + seed data (MySQL / MariaDB)
--  Import with phpMyAdmin (Import tab) or:  mysql -u root < green_ksa.sql
-- =====================================================================
SET NAMES utf8mb4;
CREATE DATABASE IF NOT EXISTS green_ksa CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE green_ksa;

SET FOREIGN_KEY_CHECKS = 0;
DROP TABLE IF EXISTS chat_messages, feedback, survey_responses, user_interests,
                     knowledge_base, initiatives, interests, users;
SET FOREIGN_KEY_CHECKS = 1;

-- 1. Registered users --------------------------------------------------
CREATE TABLE users (
  id             INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  full_name      VARCHAR(100) NOT NULL,
  username       VARCHAR(30)  NOT NULL UNIQUE,
  email          VARCHAR(120) NOT NULL UNIQUE,
  date_of_birth  DATE         NOT NULL,
  gender         ENUM('Male','Female') NOT NULL,
  academic_level VARCHAR(20)  NOT NULL,
  college        VARCHAR(80)  NOT NULL,
  home_city      VARCHAR(60)  NOT NULL,
  password_hash  VARCHAR(255) NOT NULL,
  created_at     TIMESTAMP    NOT NULL DEFAULT CURRENT_TIMESTAMP,
  last_login     DATETIME     NULL
) ENGINE=InnoDB;

-- 2. Environmental interests (lookup) + many-to-many link ----------------
CREATE TABLE interests (
  id   TINYINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  name VARCHAR(40) NOT NULL UNIQUE
) ENGINE=InnoDB;

CREATE TABLE user_interests (
  user_id     INT UNSIGNED     NOT NULL,
  interest_id TINYINT UNSIGNED NOT NULL,
  PRIMARY KEY (user_id, interest_id),
  FOREIGN KEY (user_id)     REFERENCES users(id)     ON DELETE CASCADE,
  FOREIGN KEY (interest_id) REFERENCES interests(id) ON DELETE CASCADE
) ENGINE=InnoDB;

-- 3. Survey answers --------------------------------------------------------
CREATE TABLE survey_responses (
  id                       INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  user_id                  INT UNSIGNED NOT NULL,
  topics                   VARCHAR(255) NOT NULL,
  practices                VARCHAR(255) NOT NULL,
  recycle_frequency        ENUM('Always','Sometimes','Rarely','Never') NOT NULL,
  awareness_level          TINYINT UNSIGNED NOT NULL,
  university_should_do_more ENUM('Yes','No','Not sure') NOT NULL,
  submitted_at             TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
  FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE
) ENGINE=InnoDB;

-- 4. Feedback & rating (visible to all users) ------------------------------
CREATE TABLE feedback (
  id         INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  user_id    INT UNSIGNED NOT NULL,
  survey_id  INT UNSIGNED NULL,
  rating     TINYINT UNSIGNED NOT NULL,
  comment    TEXT NOT NULL,
  created_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
  CHECK (rating BETWEEN 1 AND 5),
  FOREIGN KEY (user_id)   REFERENCES users(id)            ON DELETE CASCADE,
  FOREIGN KEY (survey_id) REFERENCES survey_responses(id) ON DELETE SET NULL
) ENGINE=InnoDB;

-- 5. AI: initiatives used by the recommendation engine ---------------------
CREATE TABLE initiatives (
  id           INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  title        VARCHAR(100) NOT NULL,
  category     VARCHAR(40)  NOT NULL,
  vision_pillar VARCHAR(40) NOT NULL,
  summary      TEXT         NOT NULL,
  keywords     VARCHAR(255) NOT NULL,
  icon         VARCHAR(16)  NOT NULL
) ENGINE=InnoDB;

-- 6. AI: chatbot knowledge base ---------------------------------------------
CREATE TABLE knowledge_base (
  id       INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  topic    VARCHAR(60)  NOT NULL,
  question VARCHAR(200) NOT NULL,
  answer   TEXT         NOT NULL,
  keywords VARCHAR(255) NOT NULL
) ENGINE=InnoDB;

-- 7. AI: chat history ---------------------------------------------------------
CREATE TABLE chat_messages (
  id            INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  user_id       INT UNSIGNED NULL,
  user_message  VARCHAR(500) NOT NULL,
  bot_reply     TEXT         NOT NULL,
  matched_topic VARCHAR(60)  NOT NULL,
  confidence    DECIMAL(4,2) NOT NULL DEFAULT 0,
  created_at    TIMESTAMP    NOT NULL DEFAULT CURRENT_TIMESTAMP,
  FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE SET NULL
) ENGINE=InnoDB;

-- ------------------------------ seed data ------------------------------------
INSERT INTO interests (name) VALUES ('Recycling'),('Renewable energy'),('Wildlife'),('Water conservation');

INSERT INTO initiatives (title, category, vision_pillar, summary, keywords, icon) VALUES
('Saudi Green Initiative', 'Environment', 'Quality of Life',
 'National programme launched in 2021 to plant 10 billion trees, restore degraded land, protect land and sea areas and cut carbon emissions.',
 'trees, afforestation, wildlife, climate change, land restoration, recycling', '🌳'),
('Middle East Green Initiative', 'Environment', 'Quality of Life',
 'A regional partnership to plant 50 billion trees across the Middle East and share clean-technology solutions to reduce emissions.',
 'trees, climate change, renewable energy, wildlife, regional cooperation', '🌍'),
('Green Riyadh', 'Urban Greening', 'Quality of Life',
 'Plans to plant millions of trees, create parks and green corridors in Riyadh to cool the city, save water and improve daily life.',
 'trees, parks, water conservation, climate change, quality of life, public transport', '🏙️'),
('National Renewable Energy Programme', 'Renewable Energy', 'Digital Transformation',
 'Expands solar and wind power so that about half of the Kingdom’s electricity can come from renewable sources by 2030.',
 'renewable energy, solar, wind, saving electricity, climate change', '☀️'),
('Sakaka Solar & Dumat Al Jandal Wind', 'Renewable Energy', 'Smart Destinations',
 'Flagship utility-scale projects in Al Jawf: the Sakaka solar plant and the Dumat Al Jandal wind farm feed clean power into the grid.',
 'renewable energy, solar, wind, saving electricity', '🌬️'),
('Circular Carbon Economy', 'Climate', 'Digital Transformation',
 'An approach that reduces, reuses, recycles and removes carbon to support the Kingdom’s net-zero target for 2060.',
 'climate change, recycling, renewable energy, reducing plastic', '♻️'),
('Water Conservation & Desalination', 'Water', 'Quality of Life',
 'Programmes that improve desalination efficiency, reduce leakage and encourage households to use water wisely.',
 'water conservation, saving water, desalination, reusable bottles', '💧'),
('National Waste Management (MWAN)', 'Recycling', 'Quality of Life',
 'The National Center for Waste Management regulates and develops waste collection, recycling and circular-economy businesses.',
 'recycling, composting, reducing plastic, reusable bottles, waste', '🗑️'),
('Red Sea Global – Regenerative Tourism', 'Tourism', 'Tourism Growth',
 'Luxury destinations on the Red Sea designed to protect coral reefs, wildlife and natural habitats while welcoming visitors.',
 'wildlife, tourism, renewable energy, water conservation, marine', '🏝️'),
('NEOM – Smart Destination', 'Smart Cities', 'Smart Destinations',
 'A planned region built around clean energy, smart services and nature-friendly urban design.',
 'renewable energy, smart city, public transport, water conservation, digital', '🏗️'),
('Wildlife & Protected Areas', 'Wildlife', 'Quality of Life',
 'Reintroduction of species such as the Arabian oryx and conservation work for the Arabian leopard in protected reserves.',
 'wildlife, protected areas, oryx, leopard, trees', '🦌'),
('AlUla & Diriyah Heritage Tourism', 'Culture', 'Culture & Heritage',
 'Heritage destinations that combine cultural tourism, careful restoration and responsible visitor numbers.',
 'tourism, heritage, culture, wildlife, public transport', '🏛️'),
('Digital Transformation for Sustainability', 'Digital', 'Digital Transformation',
 'Data and AI platforms help the Kingdom monitor energy, water and air quality and deliver e-services that save paper and travel.',
 'digital, ai, data, saving electricity, public transport, smart city', '💻');

INSERT INTO knowledge_base (topic, question, answer, keywords) VALUES
('Vision 2030', 'What is Saudi Vision 2030?', 'Saudi Vision 2030, announced in 2016, is the Kingdom’s roadmap to diversify the economy and improve quality of life. It is built on three themes: a vibrant society, a thriving economy and an ambitious nation.', 'vision 2030 saudi roadmap diversify economy themes vibrant society thriving ambitious nation'),
('Saudi Green Initiative', 'What is the Saudi Green Initiative?', 'The Saudi Green Initiative (SGI), launched in 2021, sets national targets such as planting 10 billion trees, restoring degraded land, protecting 30% of land and sea areas by 2030 and reducing carbon emissions.', 'saudi green initiative sgi trees 10 billion climate environment targets'),
('Middle East Green Initiative', 'What is the Middle East Green Initiative?', 'The Middle East Green Initiative is a regional effort that aims to plant 50 billion trees across the region and to cooperate on cutting carbon emissions.', 'middle east green initiative 50 billion trees region emissions'),
('Net zero', 'When will Saudi Arabia reach net zero?', 'The Kingdom has announced a target of reaching net-zero greenhouse-gas emissions by 2060, using the circular carbon economy approach.', 'net zero 2060 emissions carbon neutral climate target'),
('Renewable energy', 'Tell me about renewable energy in Saudi Arabia', 'The National Renewable Energy Programme is expanding solar and wind power, with a goal of generating about half of the Kingdom’s electricity from renewables by 2030. Examples include the Sakaka solar plant and the Dumat Al Jandal wind farm.', 'renewable energy solar wind power electricity sakaka dumat jandal clean'),
('Circular carbon economy', 'What is the circular carbon economy?', 'The circular carbon economy follows four steps: reduce, reuse, recycle and remove carbon emissions. It helps the Kingdom lower emissions while keeping its energy sector strong.', 'circular carbon economy reduce reuse recycle remove emissions'),
('Recycling at home', 'How can I recycle at home?', 'Separate paper, plastic, glass and metal from food waste, rinse containers, and use the recycling points in your neighbourhood or campus. Reducing and reusing first is even better than recycling.', 'recycle recycling home waste separate plastic paper glass metal bins'),
('Reduce plastic', 'How can I reduce plastic waste?', 'Carry a reusable bottle and shopping bag, avoid single-use cups and straws, buy products with less packaging, and choose refillable items when possible.', 'reduce plastic waste bottle bag single-use reusable packaging'),
('Waste management', 'Who manages waste in Saudi Arabia?', 'The National Center for Waste Management (MWAN) regulates and develops the waste sector, including collection, recycling and treatment, to support a circular economy.', 'waste management mwan national center collection treatment landfill'),
('Water conservation', 'How can I save water?', 'Fix leaking taps, take shorter showers, run washing machines with full loads, water plants at night and use treated water where suitable. Saving water matters because the Kingdom relies heavily on desalination.', 'save water conservation saving desalination tap shower leak'),
('Saving electricity', 'How can I save electricity at home?', 'Set air-conditioners to a moderate temperature, switch to LED lamps, turn off devices not in use, close curtains in the daytime and choose energy-efficient appliances.', 'save electricity energy air conditioner led lamp appliances power'),
('Public transport', 'Is public transport helping the environment?', 'Yes. Public transport such as the Riyadh Metro and bus network moves many people at once, which cuts traffic and emissions compared with every person driving alone.', 'public transport metro bus riyadh traffic emissions carpool car'),
('Wildlife', 'How is Saudi Arabia protecting wildlife?', 'Protected areas and reintroduction programmes help species such as the Arabian oryx, and conservation efforts support the Arabian leopard and its habitat.', 'wildlife animals oryx leopard protected areas reserve species conservation'),
('Trees', 'How many trees will be planted?', 'The Saudi Green Initiative aims to plant 10 billion trees in the Kingdom, and the Middle East Green Initiative aims for 50 billion trees across the region.', 'trees planting 10 billion 50 billion afforestation forest green'),
('Green Riyadh', 'What is Green Riyadh?', 'Green Riyadh is a programme to plant millions of trees and add parks and green corridors in the capital. It aims to cool the city, save water and improve quality of life.', 'green riyadh parks trees capital city cooling quality of life'),
('Tourism', 'How does tourism fit with sustainability?', 'Vision 2030 grows tourism through destinations such as AlUla, Diriyah and the Red Sea, with a focus on protecting nature and heritage and limiting environmental impact.', 'tourism alula diriyah red sea destination visitors heritage sustainable'),
('Culture and heritage', 'Tell me about culture and heritage', 'Vision 2030 promotes culture and heritage through sites such as Diriyah, Hegra in AlUla and Historic Jeddah, and through restoration, festivals and museums.', 'culture heritage diriyah alula hegra jeddah museum festival'),
('Smart destinations', 'What are smart destinations?', 'Smart destinations use digital services, clean energy and efficient design to offer visitors and residents a comfortable and sustainable experience, as planned in projects such as NEOM.', 'smart destinations neom smart city digital clean energy design'),
('Digital transformation', 'How does digital transformation help sustainability?', 'E-services and data platforms reduce paper and travel, while analytics and AI help monitor energy, water and air quality. The Saudi Data and AI Authority (SDAIA) leads national data and AI efforts.', 'digital transformation ai data sdaia e-services analytics paper'),
('Quality of life', 'What is the Quality of Life Programme?', 'The Quality of Life Programme under Vision 2030 improves daily life through parks, sports, culture, entertainment and better urban environments.', 'quality of life programme parks sports entertainment urban lifestyle'),
('Students', 'How can students help the environment?', 'Students can join campus recycling and tree-planting activities, reduce printing and plastic use, save electricity, use shared transport and share ideas through surveys and feedback.', 'students campus university help volunteer join activities environment'),
('Climate change', 'What is climate change?', 'Climate change is the long-term rise in global temperatures mainly caused by greenhouse-gas emissions. Saving energy, planting trees and using clean energy all help to slow it.', 'climate change global warming greenhouse gas temperature carbon');
