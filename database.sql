-- ============================================
-- Skillbook Academy - Base de données
-- Exécuter ce fichier dans phpMyAdmin
-- ============================================

CREATE DATABASE IF NOT EXISTS ecoomerce_formations
  DEFAULT CHARACTER SET utf8mb4
  COLLATE utf8mb4_general_ci;

USE ecoomerce_formations;

-- Table des catégories
CREATE TABLE IF NOT EXISTS categories (
  id INT AUTO_INCREMENT PRIMARY KEY,
  nom VARCHAR(255) NOT NULL
) ENGINE=InnoDB;

-- Table des produits
CREATE TABLE IF NOT EXISTS products (
  id INT AUTO_INCREMENT PRIMARY KEY,
  categorie_id INT DEFAULT NULL,
  nom VARCHAR(255) NOT NULL,
  description TEXT,
  prix DECIMAL(10,2) NOT NULL DEFAULT 0.00,
  stock INT NOT NULL DEFAULT 0,
  image VARCHAR(255) DEFAULT NULL,
  FOREIGN KEY (categorie_id) REFERENCES categories(id) ON DELETE SET NULL
) ENGINE=InnoDB;

-- Table des utilisateurs
CREATE TABLE IF NOT EXISTS users (
  id INT AUTO_INCREMENT PRIMARY KEY,
  nom VARCHAR(100) NOT NULL,
  prenom VARCHAR(100) NOT NULL,
  email VARCHAR(255) NOT NULL UNIQUE,
  password VARCHAR(255) NOT NULL,
  role ENUM('client','admin') DEFAULT 'client',
  date_creation TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB;

-- Table des commandes
CREATE TABLE IF NOT EXISTS orders (
  id INT AUTO_INCREMENT PRIMARY KEY,
  user_id INT NOT NULL,
  total DECIMAL(10,2) NOT NULL DEFAULT 0.00,
  statut ENUM('En attente','Confirmée','Expédiée','Livrée','Annulée') DEFAULT 'En attente',
  date_creation TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  date_commande DATETIME DEFAULT CURRENT_TIMESTAMP,
  adresse_livraison TEXT,
  FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE
) ENGINE=InnoDB;

-- Table des détails de commande
CREATE TABLE IF NOT EXISTS order_details (
  id INT AUTO_INCREMENT PRIMARY KEY,
  order_id INT NOT NULL,
  product_id INT NOT NULL,
  quantite INT NOT NULL DEFAULT 1,
  prix DECIMAL(10,2) NOT NULL DEFAULT 0.00,
  FOREIGN KEY (order_id) REFERENCES orders(id) ON DELETE CASCADE,
  FOREIGN KEY (product_id) REFERENCES products(id) ON DELETE CASCADE
) ENGINE=InnoDB;

-- ============================================
-- Données de démonstration
-- ============================================

-- Admin (mot de passe: admin123)
INSERT INTO users (nom, prenom, email, password, role) VALUES
('Admin', 'Super', 'admin@skillbook.com', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'admin');

-- Client test (mot de passe: client123)
INSERT INTO users (nom, prenom, email, password, role) VALUES
('Dupont', 'Jean', 'client@test.com', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'client');

-- Catégories
INSERT INTO categories (nom) VALUES
('Intelligence Artificielle'),
('Marketing Digital'),
('Design'),
('Freelancing'),
('Trading'),
('Productivité'),
('Photographie'),
('Montage Vidéo');

-- Produits
INSERT INTO products (categorie_id, nom, description, prix, stock, image) VALUES
(1, 'AI from Zero', 'Maîtrisez l\'intelligence artificielle dès les bases. Apprenez à utiliser les outils IA pour automatiser et créer.', 199.00, 50, 'AI from Zero.png'),
(1, 'Build an AI Agency', 'Lancez votre agence spécialisée en solutions IA. Stratégie, pricing et clients.', 299.00, 30, 'Build an AI Agency.png'),
(1, 'AI Automation with Make.com', 'Automatisez vos workflows avec Make.com et l\'IA. Zéro code, résultats concrets.', 149.00, 40, 'AI Automation with Make.com.png'),
(2, 'Social Media Management from Zero', 'Devenez gestionnaire de réseaux sociaux. Stratégie, création de contenu et analyse.', 179.00, 45, 'Social Media Management from Zero.png'),
(2, 'Media Buying with Meta Ads', 'Maîtrisez la publicité sur Facebook et Instagram. ROI maximisé.', 249.00, 35, 'Media Buying with Meta Ads.png'),
(3, 'UXUI Design with Figma', 'Créez des interfaces professionnelles avec Figma. Du wireframe au prototype final.', 229.00, 40, 'UXUI Design with Figma.png'),
(3, 'Photoshop 101', 'Les fondamentaux de Photoshop. Retouche, composition et création graphique.', 149.00, 50, 'Photoshop 101.png'),
(3, 'Advanced Photoshop Design', 'Techniques avancées de design. Manipulation d\'images et effets professionnels.', 199.00, 35, 'Advanced Photoshop Design.png'),
(3, 'Learn Graphic Design', 'Apprenez le design graphique de A à Z. Typographie, cou compositions.', 179.00, 45, 'Learn Graphic Design.png'),
(3, 'Master Thumbnail Design', 'Créez des miniatures accrocheuses pour maximiser vos clics.', 129.00, 55, 'Master Thumbnail Design.png'),
(4, 'Make Your First Dollar Freelancing', 'Lancez votre carrière de freelancVendez vos compétences en ligne.', 159.00, 50, 'Make Your First Dollar Freelancing.png'),
(4, 'Turn Any Call Into a Sale', 'Techniques de vente par téléphone. Scripts et closing.', 169.00, 40, 'Turn Any Call Into a Sale.png'),
(5, 'Trading Mastery PRO', 'Stratégies de trading avancées. Analyse technique et gestion des risques.', 349.00, 25, 'Trading Mastery PRO.png'),
(5, 'Trading Psychology PRO', 'Maîtrisez votre psychologie de trader. Discipline et mindset gagnant.', 199.00, 35, 'Trading Psychology PRO.png'),
(5, 'Make Your First Dollar with Crypto', 'Introduction complète au monde des cryptomonnaies. De l\'achat au trading.', 179.00, 45, 'Make Your First Dollar with Crypto.png'),
(6, 'Learn Any Skill 2x Faster', 'Méthodes d\'apprentissage accéléré. Technique de la répétition espacée.', 99.00, 60, 'Learn Any Skill 2x Faster.png'),
(6, 'The 90-Day Challenge', 'Défi transformation personnelle en 90 jours. Productivité et mindset.', 129.00, 50, 'The 90-Day Challenge.png'),
(7, 'Food Photography with Your Phone', 'Photographie culinaire avec smartphone. Composition et éclairage.', 119.00, 45, 'Food Photography with Your Phone.png'),
(8, 'Reel Editing with Premiere Pro', 'Créez des Reels viraux avec Premiere Pro. Montage rapide et effets.', 169.00, 40, 'Reel Editing with Premiere Pro.png'),
(8, 'Premiere Pro for Editors', 'Montage vidéo professionnel avec Premiere Pro. Du brut au final.', 199.00, 35, 'Premiere Pro for Editors.png'),
(8, 'Cinematic Editing with DaVinci Resolve', 'Montage cinématique gratuit avec DaVinci Resolve. Color grading inclus.', 189.00, 40, 'Cinematic Editing with DaVinci Resolve.png');
