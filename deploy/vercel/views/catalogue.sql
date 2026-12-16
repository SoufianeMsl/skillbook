CREATE TABLE users (
    id INTEGER PRIMARY KEY AUTOINCREMENT,
    nom VARCHAR(255) NOT NULL,
    prenom VARCHAR(255) NOT NULL,
    email VARCHAR(255) NOT NULL UNIQUE,
    password VARCHAR(255) NOT NULL,
    role VARCHAR(50) NOT NULL DEFAULT 'client',
    date_creation DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP
);

CREATE TABLE categories (
    id INTEGER PRIMARY KEY AUTOINCREMENT,
    nom VARCHAR(255) NOT NULL
);

CREATE TABLE products (
    id INTEGER PRIMARY KEY AUTOINCREMENT,
    categorie_id INT NOT NULL,
    nom VARCHAR(255) NOT NULL,
    description TEXT NOT NULL,
    prix DECIMAL(10,2) NOT NULL,
    stock INT NOT NULL DEFAULT 100,
    image VARCHAR(255) DEFAULT '',
    FOREIGN KEY (categorie_id) REFERENCES categories(id)
);

CREATE TABLE orders (
    id INTEGER PRIMARY KEY AUTOINCREMENT,
    user_id INT NOT NULL,
    total DECIMAL(10,2) NOT NULL,
    statut VARCHAR(50) NOT NULL DEFAULT 'En attente',
    adresse_livraison TEXT DEFAULT NULL,
    date_commande DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (user_id) REFERENCES users(id)
);

CREATE TABLE order_details (
    id INTEGER PRIMARY KEY AUTOINCREMENT,
    order_id INT NOT NULL,
    product_id INT NOT NULL,
    quantite INT NOT NULL,
    prix DECIMAL(10,2) NOT NULL,
    FOREIGN KEY (order_id) REFERENCES orders(id) ON DELETE CASCADE,
    FOREIGN KEY (product_id) REFERENCES products(id)
);

INSERT INTO categories (nom) VALUES
('Intelligence Artificielle'),
('Design & Créatif'),
('Freelancing'),
('Trading & Crypto'),
('Marketing Digital'),
('Montage Vidéo'),
('Photographie'),
('Développement Personnel');

INSERT INTO products (categorie_id, nom, description, prix, stock, image) VALUES
(4, 'Trading Psychology PRO', 'Développez l''état d''esprit d''un trader performant en maîtrisant la gestion des émotions et la discipline mentale.', 599.00, 100, 'Trading Psychology PRO.png'),
(4, 'Trading Mastery PRO', 'Formation avancée en trading couvrant l''analyse technique, les stratégies avancées et la gestion des risques.', 699.00, 100, 'Trading Mastery PRO.png'),
(4, 'Make Your First Dollar with Crypto', 'Initiation pratique aux crypto-monnaies pour comprendre les fondamentaux du blockchain et investir intelligemment.', 299.00, 100, 'Make Your First Dollar with Crypto.png'),
(5, 'Turn Any Call Into a Sale', 'Techniques avancées de vente par téléphone pour convertir chaque appel en opportunité commerciale.', 399.00, 100, 'Turn Any Call Into a Sale.png'),
(7, 'Food Photography with Your Phone', 'Apprenez à prendre des photos de nourriture époustouflantes avec votre smartphone.', 249.00, 100, 'Food Photography with Your Phone.png'),
(6, 'Reel Editing with Premiere Pro', 'Maîtrisez le montage vidéo pour créer des Reels dynamiques avec des effets et des techniques de montage modernes.', 299.00, 100, 'Reel Editing with Premiere Pro.png'),
(6, 'Premiere Pro for Editors', 'Formation complète sur Adobe Premiere Pro pour réaliser des montages vidéo professionnels.', 449.00, 100, 'Premiere Pro for Editors.png'),
(6, 'Cinematic Editing with DaVinci Resolve', 'Apprenez le montage cinématographique avec DaVinci Resolve, les effets visuels et l''étalonnage des couleurs.', 499.00, 100, 'Cinematic Editing with DaVinci Resolve.png'),
(2, 'UX/UI Design with Figma', 'Concevez des interfaces utilisateur modernes et intuitives avec Figma en appliquant les meilleures pratiques UX/UI.', 499.00, 100, 'UXUI Design with Figma.png'),
(2, 'Photoshop 101', 'Initiation complète à Adobe Photoshop pour apprendre les outils essentiels et réaliser vos premiers créations graphiques.', 199.00, 100, 'Photoshop 101.png'),
(2, 'Advanced Photoshop Design', 'Techniques avancées de Photoshop pour réaliser des créations professionnelles et des compositions complexes.', 449.00, 100, 'Advanced Photoshop Design.png'),
(2, 'Learn Graphic Design', 'Une formation complète pour maîtriser les fondamentaux du design graphique et créer des visuels professionnels.', 399.00, 100, 'Learn Graphic Design.png'),
(2, 'Master Thumbnail Design', 'Apprenez à créer des miniatures attractives et captivantes qui augmentent considérablement vos clics.', 249.00, 100, 'Master Thumbnail Design.png'),
(5, 'Social Media Management from Zero', 'Maîtrisez la gestion des réseaux sociaux : création de contenu, gestion de communauté et développement d''une audience active.', 349.00, 100, 'Social Media Management from Zero.png'),
(5, 'Media Buying with Meta Ads', 'Apprenez à créer et gérer des publicités efficaces sur Facebook et Instagram pour générer des ventes.', 399.00, 100, 'Media Buying with Meta Ads.png'),
(3, 'Make Your First Dollar Freelancing', 'Guide pratique pour lancer votre activité de freelance, trouver vos premiers clients et générer des revenus.', 299.00, 100, 'Make Your First Dollar Freelancing.png'),
(1, 'AI from Zero', 'Initiation à l''intelligence artificielle : comprenez les bases du machine learning et de l''IA.', 199.00, 100, 'AI from Zero.png'),
(1, 'Build an AI Agency', 'Créez et développez votre propre agence spécialisée en intelligence artificielle. Modèle économique complet.', 599.00, 100, 'Build an AI Agency.png'),
(1, 'AI Automation with Make.com', 'Automatisez vos tâches et workflows grâce à Make.com et créez des systèmes intelligents.', 499.00, 100, 'AI Automation with Make.com.png'),
(8, 'Learn Any Skill 2x Faster', 'Techniques d''apprentissage accéléré pour acquérir de nouvelles compétences plus rapidement et efficacement.', 249.00, 100, 'Learn Any Skill 2x Faster.png'),
(8, 'The 90-Day Challenge', 'Défi de transformation personnelle sur 90 jours pour développer la productivité et la gestion du temps.', 299.00, 100, 'The 90-Day Challenge.png');
