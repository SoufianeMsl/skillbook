-- Données fictives à importer après schema.sql, dans une base neuve.
SET NAMES utf8mb4;
INSERT INTO categories (id, nom) VALUES
(1, 'Design'),
(2, 'Vidéo'),
(3, 'IA'),
(4, 'Business');
INSERT INTO products (categorie_id, nom, description, prix, stock, image) VALUES
(1, 'UX/UI Design avec Figma', 'Passez du croquis au prototype en créant les écrans et les composants d’une application mobile.', 250, 20, 'UXUI Design with Figma.png'),
(2, 'Montage avec Premiere Pro', 'Organisez les rushes, synchronisez le son et exportez une séquence prête à publier.', 320, 20, 'Premiere Pro for Editors.png'),
(3, 'Automatisation avec Make', 'Construisez un scénario qui trie les réponses à un formulaire et prépare une notification.', 220, 20, 'AI Automation with Make.com.png'),
(1, 'Les bases du graphisme', 'Travaillez la couleur, les contrastes et la hiérarchie du texte pour composer une affiche.', 180, 20, 'Learn Graphic Design.png'),
(2, 'Étalonnage avec DaVinci Resolve', 'Corrigez les écarts entre plans et donnez une identité visuelle cohérente à un court métrage.', 390, 20, 'Cinematic Editing with DaVinci Resolve.png'),
(4, 'Première mission freelance', 'Définissez une prestation, chiffrez le travail et structurez une proposition client.', 160, 20, 'Make Your First Dollar Freelancing.png'),
(1, 'Photoshop pour débutants', 'Découvrez les calques, les masques et les corrections non destructives.', 190, 20, 'Photoshop 101.png'),
(3, 'Découvrir l’intelligence artificielle', 'Identifiez les usages de l’IA et apprenez à vérifier les résultats produits.', 150, 20, 'AI from Zero.png'),
(4, 'Gérer les réseaux sociaux', 'Préparez un calendrier de publications et analysez les performances d’une campagne.', 270, 20, 'Social Media Management from Zero.png');
