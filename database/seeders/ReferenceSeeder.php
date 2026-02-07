<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class ReferenceSeeder extends Seeder
{
    public function run(): void
    {
        // 1. TYPES D'UTILISATEURS
        DB::table('type_utilisateur')->insertOrIgnore([
            ['id_type' => 1, 'nom_type' => 'Étudiant', 'duree_emprunt_max' => 14, 'nombre_emprunts_max' => 5, 'nombre_renouvellements_max' => 2, 'penalite_par_jour' => 1.00, 'description' => 'Étudiant de licence ou master'],
            ['id_type' => 2, 'nom_type' => 'Doctorant', 'duree_emprunt_max' => 30, 'nombre_emprunts_max' => 10, 'nombre_renouvellements_max' => 3, 'penalite_par_jour' => 1.00, 'description' => 'Étudiant en doctorat ou recherche'],
            ['id_type' => 3, 'nom_type' => 'Enseignant', 'duree_emprunt_max' => 60, 'nombre_emprunts_max' => 15, 'nombre_renouvellements_max' => 5, 'penalite_par_jour' => 0.50, 'description' => 'Professeur ou enseignant-chercheur'],
            ['id_type' => 4, 'nom_type' => 'Personnel', 'duree_emprunt_max' => 21, 'nombre_emprunts_max' => 8, 'nombre_renouvellements_max' => 2, 'penalite_par_jour' => 1.00, 'description' => 'Personnel administratif ou technique'],
            ['id_type' => 5, 'nom_type' => 'Chercheur', 'duree_emprunt_max' => 90, 'nombre_emprunts_max' => 20, 'nombre_renouvellements_max' => 5, 'penalite_par_jour' => 0.50, 'description' => 'Chercheur affilié à l université'],
        ]);

        // 2. SUCCURSALES
        DB::table('succursale')->insertOrIgnore([
            ['id_succursale' => 1, 'nom' => 'Bibliothèque Centrale', 'adresse' => '1 Avenue de l Université', 'code_postal' => '75005', 'ville' => 'Paris', 'telephone' => '0144075800', 'email' => 'centrale@biblio.univ.fr', 'horaire_ouverture' => '08:00:00', 'horaire_fermeture' => '20:00:00', 'capacite_maximale' => 500, 'actif' => true],
            ['id_succursale' => 2, 'nom' => 'Bibliothèque Sciences', 'adresse' => '15 Rue des Sciences', 'code_postal' => '75013', 'ville' => 'Paris', 'telephone' => '0144075801', 'email' => 'sciences@biblio.univ.fr', 'horaire_ouverture' => '08:30:00', 'horaire_fermeture' => '19:00:00', 'capacite_maximale' => 300, 'actif' => true],
            ['id_succursale' => 3, 'nom' => 'Bibliothèque Droit', 'adresse' => '28 Boulevard Saint-Germain', 'code_postal' => '75006', 'ville' => 'Paris', 'telephone' => '0144075802', 'email' => 'droit@biblio.univ.fr', 'horaire_ouverture' => '09:00:00', 'horaire_fermeture' => '18:00:00', 'capacite_maximale' => 200, 'actif' => true],
            ['id_succursale' => 4, 'nom' => 'Bibliothèque Lettres', 'adresse' => '42 Rue Victor Hugo', 'code_postal' => '75018', 'ville' => 'Paris', 'telephone' => '0144075803', 'email' => 'lettres@biblio.univ.fr', 'horaire_ouverture' => '08:30:00', 'horaire_fermeture' => '19:30:00', 'capacite_maximale' => 250, 'actif' => true],
            ['id_succursale' => 5, 'nom' => 'Bibliothèque Médecine', 'adresse' => '78 Avenue de la Santé', 'code_postal' => '75014', 'ville' => 'Paris', 'telephone' => '0144075804', 'email' => 'medecine@biblio.univ.fr', 'horaire_ouverture' => '08:00:00', 'horaire_fermeture' => '18:00:00', 'capacite_maximale' => 180, 'actif' => true],
        ]);

        // 3. CATEGORIES
        DB::table('categorie')->insertOrIgnore([
            ['id_categorie' => 1, 'nom_categorie' => 'Informatique', 'code_dewey' => '000', 'description' => 'Sciences informatiques et technologies de l information', 'categorie_parent' => NULL],
            ['id_categorie' => 2, 'nom_categorie' => 'Philosophie', 'code_dewey' => '100', 'description' => 'Philosophie, psychologie et logique', 'categorie_parent' => NULL],
            ['id_categorie' => 3, 'nom_categorie' => 'Sciences sociales', 'code_dewey' => '300', 'description' => 'Sociologie, anthropologie, sciences politiques', 'categorie_parent' => NULL],
            ['id_categorie' => 4, 'nom_categorie' => 'Langues', 'code_dewey' => '400', 'description' => 'Linguistique et langues étrangères', 'categorie_parent' => NULL],
            ['id_categorie' => 5, 'nom_categorie' => 'Sciences pures', 'code_dewey' => '500', 'description' => 'Mathématiques, physique, chimie, biologie', 'categorie_parent' => NULL],
            ['id_categorie' => 6, 'nom_categorie' => 'Sciences appliquées', 'code_dewey' => '600', 'description' => 'Médecine, ingénierie, agriculture', 'categorie_parent' => NULL],
            ['id_categorie' => 7, 'nom_categorie' => 'Arts', 'code_dewey' => '700', 'description' => 'Beaux-arts, musique, sports', 'categorie_parent' => NULL],
            ['id_categorie' => 8, 'nom_categorie' => 'Littérature', 'code_dewey' => '800', 'description' => 'Littérature et rhétorique', 'categorie_parent' => NULL],
            ['id_categorie' => 9, 'nom_categorie' => 'Histoire', 'code_dewey' => '900', 'description' => 'Histoire, géographie, biographies', 'categorie_parent' => NULL],
            ['id_categorie' => 10, 'nom_categorie' => 'Droit', 'code_dewey' => '340', 'description' => 'Sciences juridiques', 'categorie_parent' => NULL],
        ]);
        // Sous-categories (IDs 11-15 based on auto-increment continuation or hardcoded if necessary. SQL implies continuation)
        // I will hardcode IDs to be safe and match potential FK references if any (though Categories are usually referenced by ID in app)
        DB::table('categorie')->insertOrIgnore([
            ['id_categorie' => 11, 'nom_categorie' => 'Programmation', 'code_dewey' => '005', 'description' => 'Langages de programmation et développement', 'categorie_parent' => 1],
            ['id_categorie' => 12, 'nom_categorie' => 'Bases de données', 'code_dewey' => '005.74', 'description' => 'Systèmes de gestion de bases de données', 'categorie_parent' => 1],
            ['id_categorie' => 13, 'nom_categorie' => 'Intelligence Artificielle', 'code_dewey' => '006.3', 'description' => 'IA, Machine Learning, Deep Learning', 'categorie_parent' => 1],
            ['id_categorie' => 14, 'nom_categorie' => 'Mathématiques', 'code_dewey' => '510', 'description' => 'Algèbre, analyse, géométrie', 'categorie_parent' => 5],
            ['id_categorie' => 15, 'nom_categorie' => 'Médecine', 'code_dewey' => '610', 'description' => 'Sciences médicales et santé', 'categorie_parent' => 6],
        ]);

        // 4. AUTEURS
        DB::table('auteur')->insertOrIgnore([
            ['id_auteur' => 1, 'nom' => 'Hugo', 'prenom' => 'Victor', 'date_naissance' => '1802-02-26', 'date_deces' => '1885-05-22', 'nationalite' => 'Française', 'biographie' => 'Écrivain romantique français, auteur des Misérables'],
            ['id_auteur' => 2, 'nom' => 'Camus', 'prenom' => 'Albert', 'date_naissance' => '1913-11-07', 'date_deces' => '1960-01-04', 'nationalite' => 'Française', 'biographie' => 'Écrivain et philosophe, prix Nobel de littérature'],
            ['id_auteur' => 3, 'nom' => 'Dumas', 'prenom' => 'Alexandre', 'date_naissance' => '1802-07-24', 'date_deces' => '1870-12-05', 'nationalite' => 'Française', 'biographie' => 'Romancier célèbre pour Les Trois Mousquetaires'],
            ['id_auteur' => 4, 'nom' => 'Zola', 'prenom' => 'Émile', 'date_naissance' => '1840-04-02', 'date_deces' => '1902-09-29', 'nationalite' => 'Française', 'biographie' => 'Chef de file du naturalisme'],
            ['id_auteur' => 5, 'nom' => 'Proust', 'prenom' => 'Marcel', 'date_naissance' => '1871-07-10', 'date_deces' => '1922-11-18', 'nationalite' => 'Française', 'biographie' => 'Auteur de À la recherche du temps perdu'],
            ['id_auteur' => 6, 'nom' => 'Sartre', 'prenom' => 'Jean-Paul', 'date_naissance' => '1905-06-21', 'date_deces' => '1980-04-15', 'nationalite' => 'Française', 'biographie' => 'Philosophe existentialiste'],
            ['id_auteur' => 7, 'nom' => 'Beauvoir', 'prenom' => 'Simone de', 'date_naissance' => '1908-01-09', 'date_deces' => '1986-04-14', 'nationalite' => 'Française', 'biographie' => 'Philosophe et écrivaine féministe'],
            ['id_auteur' => 8, 'nom' => 'Voltaire', 'prenom' => NULL, 'date_naissance' => '1694-11-21', 'date_deces' => '1778-05-30', 'nationalite' => 'Française', 'biographie' => 'Philosophe des Lumières'],
            ['id_auteur' => 9, 'nom' => 'Rousseau', 'prenom' => 'Jean-Jacques', 'date_naissance' => '1712-06-28', 'date_deces' => '1778-07-02', 'nationalite' => 'Suisse', 'biographie' => 'Philosophe et écrivain des Lumières'],
            ['id_auteur' => 10, 'nom' => 'Descartes', 'prenom' => 'René', 'date_naissance' => '1596-03-31', 'date_deces' => '1650-02-11', 'nationalite' => 'Française', 'biographie' => 'Philosophe et mathématicien'],
            ['id_auteur' => 11, 'nom' => 'Knuth', 'prenom' => 'Donald', 'date_naissance' => '1938-01-10', 'date_deces' => NULL, 'nationalite' => 'Américaine', 'biographie' => 'Informaticien, auteur de The Art of Computer Programming'],
            ['id_auteur' => 12, 'nom' => 'Tanenbaum', 'prenom' => 'Andrew', 'date_naissance' => '1944-03-16', 'date_deces' => NULL, 'nationalite' => 'Américaine', 'biographie' => 'Informaticien, spécialiste des systèmes d exploitation'],
            ['id_auteur' => 13, 'nom' => 'Silberschatz', 'prenom' => 'Abraham', 'date_naissance' => '1952-01-19', 'date_deces' => NULL, 'nationalite' => 'Américaine', 'biographie' => 'Professeur, expert en bases de données'],
            ['id_auteur' => 14, 'nom' => 'Cormen', 'prenom' => 'Thomas', 'date_naissance' => '1956-07-01', 'date_deces' => NULL, 'nationalite' => 'Américaine', 'biographie' => 'Co-auteur d Introduction to Algorithms'],
            ['id_auteur' => 15, 'nom' => 'Goodfellow', 'prenom' => 'Ian', 'date_naissance' => '1987-03-17', 'date_deces' => NULL, 'nationalite' => 'Canadienne', 'biographie' => 'Chercheur en deep learning'],
            ['id_auteur' => 16, 'nom' => 'Russell', 'prenom' => 'Stuart', 'date_naissance' => '1962-05-02', 'date_deces' => NULL, 'nationalite' => 'Britannique', 'biographie' => 'Professeur, expert en IA'],
            ['id_auteur' => 17, 'nom' => 'Norvig', 'prenom' => 'Peter', 'date_naissance' => '1956-12-14', 'date_deces' => NULL, 'nationalite' => 'Américaine', 'biographie' => 'Co-auteur d Artificial Intelligence: A Modern Approach'],
            ['id_auteur' => 18, 'nom' => 'Einstein', 'prenom' => 'Albert', 'date_naissance' => '1879-03-14', 'date_deces' => '1955-04-18', 'nationalite' => 'Allemande', 'biographie' => 'Physicien théoricien, théorie de la relativité'],
            ['id_auteur' => 19, 'nom' => 'Hawking', 'prenom' => 'Stephen', 'date_naissance' => '1942-01-08', 'date_deces' => '2018-03-14', 'nationalite' => 'Britannique', 'biographie' => 'Physicien théoricien et cosmologiste'],
            ['id_auteur' => 20, 'nom' => 'Feynman', 'prenom' => 'Richard', 'date_naissance' => '1918-05-11', 'date_deces' => '1988-02-15', 'nationalite' => 'Américaine', 'biographie' => 'Physicien, prix Nobel de physique'],
            ['id_auteur' => 21, 'nom' => 'Curie', 'prenom' => 'Marie', 'date_naissance' => '1867-11-07', 'date_deces' => '1934-07-04', 'nationalite' => 'Polonaise', 'biographie' => 'Physicienne et chimiste, double prix Nobel'],
            ['id_auteur' => 22, 'nom' => 'Darwin', 'prenom' => 'Charles', 'date_naissance' => '1809-02-12', 'date_deces' => '1882-04-19', 'nationalite' => 'Britannique', 'biographie' => 'Naturaliste, théorie de l évolution'],
            ['id_auteur' => 23, 'nom' => 'Shakespeare', 'prenom' => 'William', 'date_naissance' => '1564-04-23', 'date_deces' => '1616-04-23', 'nationalite' => 'Anglaise', 'biographie' => 'Dramaturge et poète'],
            ['id_auteur' => 24, 'nom' => 'Cervantes', 'prenom' => 'Miguel de', 'date_naissance' => '1547-09-29', 'date_deces' => '1616-04-22', 'nationalite' => 'Espagnole', 'biographie' => 'Auteur de Don Quichotte'],
            ['id_auteur' => 25, 'nom' => 'Tolstoï', 'prenom' => 'Léon', 'date_naissance' => '1828-09-09', 'date_deces' => '1910-11-20', 'nationalite' => 'Russe', 'biographie' => 'Auteur de Guerre et Paix'],
            ['id_auteur' => 26, 'nom' => 'Dostoïevski', 'prenom' => 'Fiodor', 'date_naissance' => '1821-11-11', 'date_deces' => '1881-02-09', 'nationalite' => 'Russe', 'biographie' => 'Auteur de Crime et Châtiment'],
            ['id_auteur' => 27, 'nom' => 'Orwell', 'prenom' => 'George', 'date_naissance' => '1903-06-25', 'date_deces' => '1950-01-21', 'nationalite' => 'Britannique', 'biographie' => 'Auteur de 1984'],
            ['id_auteur' => 28, 'nom' => 'Kafka', 'prenom' => 'Franz', 'date_naissance' => '1883-07-03', 'date_deces' => '1924-06-03', 'nationalite' => 'Tchèque', 'biographie' => 'Auteur de La Métamorphose'],
            ['id_auteur' => 29, 'nom' => 'Kant', 'prenom' => 'Emmanuel', 'date_naissance' => '1724-04-22', 'date_deces' => '1804-02-12', 'nationalite' => 'Prussienne', 'biographie' => 'Philosophe, auteur de la Critique de la raison pure'],
        ]);

        // 5. EDITEURS
        DB::table('editeur')->insertOrIgnore([
            ['id_editeur' => 1, 'nom_editeur' => 'Gallimard', 'pays' => 'France', 'ville' => 'Paris', 'site_web' => 'https://www.gallimard.fr'],
            ['id_editeur' => 2, 'nom_editeur' => 'Flammarion', 'pays' => 'France', 'ville' => 'Paris', 'site_web' => 'https://www.flammarion.com'],
            ['id_editeur' => 3, 'nom_editeur' => 'Hachette', 'pays' => 'France', 'ville' => 'Paris', 'site_web' => 'https://www.hachette.fr'],
            ['id_editeur' => 4, 'nom_editeur' => 'Le Seuil', 'pays' => 'France', 'ville' => 'Paris', 'site_web' => 'https://www.seuil.com'],
            ['id_editeur' => 5, 'nom_editeur' => 'Grasset', 'pays' => 'France', 'ville' => 'Paris', 'site_web' => 'https://www.grasset.fr'],
            ['id_editeur' => 6, 'nom_editeur' => 'Dunod', 'pays' => 'France', 'ville' => 'Paris', 'site_web' => 'https://www.dunod.com'],
            ['id_editeur' => 7, 'nom_editeur' => 'Pearson', 'pays' => 'États-Unis', 'ville' => 'New York', 'site_web' => 'https://www.pearson.com'],
            ['id_editeur' => 8, 'nom_editeur' => 'MIT Press', 'pays' => 'États-Unis', 'ville' => 'Cambridge', 'site_web' => 'https://mitpress.mit.edu'],
            ['id_editeur' => 9, 'nom_editeur' => 'Springer', 'pays' => 'Allemagne', 'ville' => 'Berlin', 'site_web' => 'https://www.springer.com'],
            ['id_editeur' => 10, 'nom_editeur' => 'Oxford University Press', 'pays' => 'Royaume-Uni', 'ville' => 'Oxford', 'site_web' => 'https://global.oup.com'],
            ['id_editeur' => 11, 'nom_editeur' => 'Cambridge University Press', 'pays' => 'Royaume-Uni', 'ville' => 'Cambridge', 'site_web' => 'https://www.cambridge.org'],
            ['id_editeur' => 12, 'nom_editeur' => 'Eyrolles', 'pays' => 'France', 'ville' => 'Paris', 'site_web' => 'https://www.eyrolles.com'],
            ['id_editeur' => 13, 'nom_editeur' => 'O Reilly', 'pays' => 'États-Unis', 'ville' => 'Sebastopol', 'site_web' => 'https://www.oreilly.com'],
            ['id_editeur' => 14, 'nom_editeur' => 'Wiley', 'pays' => 'États-Unis', 'ville' => 'Hoboken', 'site_web' => 'https://www.wiley.com'],
            ['id_editeur' => 15, 'nom_editeur' => 'Elsevier', 'pays' => 'Pays-Bas', 'ville' => 'Amsterdam', 'site_web' => 'https://www.elsevier.com'],
        ]);
    }
}
