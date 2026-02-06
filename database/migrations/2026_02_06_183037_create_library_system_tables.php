<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        // type_utilisateur
        Schema::create('type_utilisateur', function (Blueprint $table) {
            $table->increments('id_type');
            $table->string('nom_type', 50)->unique();
            $table->integer('duree_emprunt_max');
            $table->integer('nombre_emprunts_max');
            $table->integer('nombre_renouvellements_max');
            $table->decimal('penalite_par_jour', 5, 2);
            $table->text('description')->nullable();
            $table->timestamp('date_creation')->useCurrent();
        });
        
        DB::statement("ALTER TABLE type_utilisateur ADD CONSTRAINT chk_tu_duree CHECK (duree_emprunt_max > 0)");
        DB::statement("ALTER TABLE type_utilisateur ADD CONSTRAINT chk_tu_nb_emp CHECK (nombre_emprunts_max > 0)");
        DB::statement("ALTER TABLE type_utilisateur ADD CONSTRAINT chk_tu_nb_ren CHECK (nombre_renouvellements_max >= 0)");
        DB::statement("ALTER TABLE type_utilisateur ADD CONSTRAINT chk_tu_pen CHECK (penalite_par_jour >= 0)");

        // succursale
        Schema::create('succursale', function (Blueprint $table) {
            $table->increments('id_succursale');
            $table->string('nom', 100);
            $table->string('adresse', 255);
            $table->string('code_postal', 10);
            $table->string('ville', 100);
            $table->string('telephone', 20)->nullable();
            $table->string('email', 100)->nullable();
            $table->time('horaire_ouverture')->nullable();
            $table->time('horaire_fermeture')->nullable();
            $table->integer('capacite_maximale')->nullable();
            $table->boolean('actif')->default(true);
            $table->timestamp('date_creation')->useCurrent();
            
            $table->unique(['nom', 'ville']);
        });

        // utilisateur
        Schema::create('utilisateur', function (Blueprint $table) {
            $table->increments('id_utilisateur');
            $table->unsignedInteger('id_type');
            $table->string('numero_carte', 20)->unique();
            $table->string('nom', 100);
            $table->string('prenom', 100);
            $table->string('email', 150)->unique();
            $table->timestamp('email_verified_at')->nullable();
            $table->string('telephone', 20)->nullable();
            $table->date('date_naissance')->nullable();
            $table->string('adresse', 255)->nullable();
            $table->string('code_postal', 10)->nullable();
            $table->string('ville', 100)->nullable();
            $table->date('date_inscription')->default(DB::raw('CURRENT_DATE')); 
            $table->date('date_expiration')->nullable();
            $table->string('statut_compte', 20)->default('actif');
            $table->string('photo_url', 255)->nullable();
            $table->string('password', 255);
            $table->rememberToken();
            $table->timestamp('derniere_connexion')->nullable();
            $table->timestamp('date_creation')->useCurrent();
            $table->timestamp('date_modification')->useCurrent();
            
            $table->foreign('id_type')->references('id_type')->on('type_utilisateur');
        });
        
        DB::statement("ALTER TABLE utilisateur ADD CONSTRAINT chk_u_statut CHECK (statut_compte IN ('actif', 'suspendu', 'expire', 'bloque'))");

        // categorie
        Schema::create('categorie', function (Blueprint $table) {
            $table->increments('id_categorie');
            $table->string('nom_categorie', 100)->unique();
            $table->string('code_dewey', 10)->nullable();
            $table->text('description')->nullable();
            $table->unsignedInteger('categorie_parent')->nullable();
            $table->timestamp('date_creation')->useCurrent();
            
            $table->foreign('categorie_parent')->references('id_categorie')->on('categorie');
        });

        // auteur
        Schema::create('auteur', function (Blueprint $table) {
            $table->increments('id_auteur');
            $table->string('nom', 100);
            $table->string('prenom', 100)->nullable();
            $table->date('date_naissance')->nullable();
            $table->date('date_deces')->nullable();
            $table->string('nationalite', 50)->nullable();
            $table->text('biographie')->nullable();
            $table->string('photo_url', 255)->nullable();
            $table->timestamp('date_creation')->useCurrent();
        });

        // editeur
        Schema::create('editeur', function (Blueprint $table) {
            $table->increments('id_editeur');
            $table->string('nom_editeur', 150);
            $table->string('pays', 100)->nullable();
            $table->string('ville', 100)->nullable();
            $table->string('site_web', 255)->nullable();
            $table->string('email', 100)->nullable();
            $table->timestamp('date_creation')->useCurrent();
        });

        // ouvrage
        Schema::create('ouvrage', function (Blueprint $table) {
            $table->string('isbn', 20)->primary();
            $table->unsignedInteger('id_editeur')->nullable();
            $table->string('titre', 255);
            $table->string('sous_titre', 255)->nullable();
            $table->text('resume')->nullable();
            $table->integer('annee_publication')->nullable();
            $table->integer('nombre_pages')->nullable();
            $table->string('langue', 50)->default('Français');
            $table->string('edition', 50)->nullable();
            $table->string('image_couverture', 255)->nullable();
            $table->string('type_ouvrage', 20)->default('livre');
            $table->decimal('popularite_score', 3, 2)->default(0.00);
            $table->integer('nombre_consultations')->default(0);
            $table->date('date_ajout_catalogue')->default(DB::raw('CURRENT_DATE'));
            $table->timestamp('date_creation')->useCurrent();
            $table->timestamp('date_modification')->useCurrent();
            
            $table->foreign('id_editeur')->references('id_editeur')->on('editeur');
        });

         DB::statement("ALTER TABLE ouvrage ADD CONSTRAINT chk_o_type CHECK (type_ouvrage IN ('livre', 'revue', 'these', 'memoire', 'periodique', 'DVD', 'CD'))");


        // exemplaire
        Schema::create('exemplaire', function (Blueprint $table) {
            $table->increments('id_exemplaire');
            $table->string('isbn', 20);
            $table->unsignedInteger('id_succursale');
            $table->string('numero_exemplaire', 50);
            $table->date('date_acquisition');
            $table->decimal('prix_achat', 10, 2)->nullable();
            $table->string('etat', 20)->default('disponible');
            $table->date('date_dernier_entretien')->nullable();
            $table->text('notes')->nullable();
            $table->string('code_barre', 50)->unique()->nullable();
            $table->timestamp('date_creation')->useCurrent();
            $table->timestamp('date_modification')->useCurrent();
            
            $table->foreign('isbn')->references('isbn')->on('ouvrage')->onDelete('cascade');
            $table->foreign('id_succursale')->references('id_succursale')->on('succursale');
            
            $table->unique(['isbn', 'numero_exemplaire', 'id_succursale']);
        });
        
         DB::statement("ALTER TABLE exemplaire ADD CONSTRAINT chk_e_etat CHECK (etat IN ('disponible', 'emprunte', 'reserve', 'en_reparation', 'perdu', 'retire'))");


        // emprunt
        Schema::create('emprunt', function (Blueprint $table) {
            $table->increments('id_emprunt');
            $table->unsignedInteger('id_utilisateur');
            $table->unsignedInteger('id_exemplaire');
            $table->date('date_emprunt')->default(DB::raw('CURRENT_DATE'));
            $table->date('date_retour_prevue');
            $table->date('date_retour_effective')->nullable();
            $table->integer('nombre_renouvellements')->default(0);
            $table->string('statut', 20)->default('en_cours');
            $table->text('notes')->nullable();
            $table->timestamp('date_creation')->useCurrent();
            $table->timestamp('date_modification')->useCurrent();
            
            $table->foreign('id_utilisateur')->references('id_utilisateur')->on('utilisateur');
            $table->foreign('id_exemplaire')->references('id_exemplaire')->on('exemplaire');
        });
        
        DB::statement("ALTER TABLE emprunt ADD CONSTRAINT chk_emp_statut CHECK (statut IN ('en_cours', 'termine', 'en_retard', 'perdu'))");
        DB::statement("ALTER TABLE emprunt ADD CONSTRAINT chk_emp_dates CHECK (date_retour_prevue > date_emprunt)");
        DB::statement("ALTER TABLE emprunt ADD CONSTRAINT chk_emp_retour CHECK (date_retour_effective IS NULL OR date_retour_effective >= date_emprunt)");

        // reservation
        Schema::create('reservation', function (Blueprint $table) {
            $table->increments('id_reservation');
            $table->unsignedInteger('id_utilisateur');
            $table->string('isbn', 20);
            $table->date('date_reservation')->default(DB::raw('CURRENT_DATE'));
            $table->date('date_expiration');
            $table->string('statut', 20)->default('en_attente');
            $table->timestamp('date_notification')->nullable();
            $table->unsignedInteger('id_succursale_retrait')->nullable();
            $table->text('notes')->nullable();
            $table->timestamp('date_creation')->useCurrent();
            $table->timestamp('date_modification')->useCurrent();
            
            $table->foreign('id_utilisateur')->references('id_utilisateur')->on('utilisateur');
            $table->foreign('isbn')->references('isbn')->on('ouvrage'); // No onDelete cascade in SQL
            $table->foreign('id_succursale_retrait')->references('id_succursale')->on('succursale');
        });
        
        DB::statement("ALTER TABLE reservation ADD CONSTRAINT chk_res_statut CHECK (statut IN ('en_attente', 'prete', 'annulee', 'expiree', 'recuperee'))");

        // penalite
        Schema::create('penalite', function (Blueprint $table) {
            $table->increments('id_penalite');
            $table->unsignedInteger('id_utilisateur');
            $table->unsignedInteger('id_emprunt')->nullable();
            $table->decimal('montant', 10, 2);
            $table->text('motif');
            $table->date('date_creation')->default(DB::raw('CURRENT_DATE'));
            $table->date('date_paiement')->nullable();
            $table->string('statut_paiement', 20)->default('non_paye');
            $table->string('mode_paiement', 20)->nullable();
            $table->string('reference_paiement', 100)->nullable();
            $table->text('notes')->nullable();
            $table->timestamp('date_modification')->useCurrent();
            
            $table->foreign('id_utilisateur')->references('id_utilisateur')->on('utilisateur');
            $table->foreign('id_emprunt')->references('id_emprunt')->on('emprunt');
        });
        
        DB::statement("ALTER TABLE penalite ADD CONSTRAINT chk_pen_montant CHECK (montant >= 0)");
        DB::statement("ALTER TABLE penalite ADD CONSTRAINT chk_pen_statut CHECK (statut_paiement IN ('non_paye', 'paye', 'annule', 'en_attente'))");
        DB::statement("ALTER TABLE penalite ADD CONSTRAINT chk_pen_mode CHECK (mode_paiement IN ('especes', 'carte', 'virement', 'cheque', 'exoneration'))");


        // ouvrage_auteur
        Schema::create('ouvrage_auteur', function (Blueprint $table) {
            $table->string('isbn', 20);
            $table->unsignedInteger('id_auteur');
            $table->integer('ordre_auteur')->default(1);
            $table->string('role', 30)->default('auteur_principal');
            
            $table->primary(['isbn', 'id_auteur']);
            $table->foreign('isbn')->references('isbn')->on('ouvrage')->onDelete('cascade');
            $table->foreign('id_auteur')->references('id_auteur')->on('auteur')->onDelete('cascade');
        });
        
        DB::statement("ALTER TABLE ouvrage_auteur ADD CONSTRAINT chk_oa_role CHECK (role IN ('auteur_principal', 'co_auteur', 'traducteur', 'illustrateur', 'editeur_scientifique'))");


        // ouvrage_categorie
        Schema::create('ouvrage_categorie', function (Blueprint $table) {
            $table->string('isbn', 20);
            $table->unsignedInteger('id_categorie');
            
            $table->primary(['isbn', 'id_categorie']);
            $table->foreign('isbn')->references('isbn')->on('ouvrage')->onDelete('cascade');
            $table->foreign('id_categorie')->references('id_categorie')->on('categorie')->onDelete('cascade');
        });

        // avis
        Schema::create('avis', function (Blueprint $table) {
            $table->increments('id_avis');
            $table->unsignedInteger('id_utilisateur');
            $table->string('isbn', 20);
            $table->integer('note');
            $table->text('commentaire')->nullable();
            $table->date('date_avis')->default(DB::raw('CURRENT_DATE'));
            $table->string('statut_moderation', 20)->default('en_attente');
            $table->timestamp('date_moderation')->nullable();
            $table->unsignedInteger('moderateur_id')->nullable();
            $table->integer('utile_count')->default(0);
            $table->timestamp('date_creation')->useCurrent();
            $table->timestamp('date_modification')->useCurrent();

            $table->foreign('id_utilisateur')->references('id_utilisateur')->on('utilisateur');
            $table->foreign('isbn')->references('isbn')->on('ouvrage')->onDelete('cascade');
            $table->foreign('moderateur_id')->references('id_utilisateur')->on('utilisateur');
            
            $table->unique(['id_utilisateur', 'isbn']);
        });
        
        DB::statement("ALTER TABLE avis ADD CONSTRAINT chk_avis_note CHECK (note BETWEEN 1 AND 5)");
        DB::statement("ALTER TABLE avis ADD CONSTRAINT chk_avis_statut CHECK (statut_moderation IN ('en_attente', 'approuve', 'rejete'))");


        // notification
        Schema::create('notification', function (Blueprint $table) {
            $table->increments('id_notification');
            $table->unsignedInteger('id_utilisateur');
            $table->string('type_notification', 30);
            $table->text('message');
            $table->timestamp('date_envoi')->useCurrent();
            $table->timestamp('date_lecture')->nullable();
            $table->string('statut', 20)->default('envoyee');
            $table->string('canal', 20)->default('email');
            $table->integer('reference_id')->nullable();
            $table->timestamp('date_creation')->useCurrent();
            
            $table->foreign('id_utilisateur')->references('id_utilisateur')->on('utilisateur');
        });
        
        DB::statement("ALTER TABLE notification ADD CONSTRAINT chk_notif_type CHECK (type_notification IN ('rappel', 'retard', 'reservation_disponible', 'nouvelle_acquisition', 'penalite', 'renouvellement', 'expiration_carte'))");
        DB::statement("ALTER TABLE notification ADD CONSTRAINT chk_notif_statut CHECK (statut IN ('envoyee', 'lue', 'echouee'))");
        DB::statement("ALTER TABLE notification ADD CONSTRAINT chk_notif_canal CHECK (canal IN ('email', 'sms', 'notification_app'))");


        // historique_connexion
        Schema::create('historique_connexion', function (Blueprint $table) {
            $table->increments('id_connexion');
            $table->unsignedInteger('id_utilisateur');
            $table->timestamp('date_connexion')->useCurrent();
            $table->string('adresse_ip', 45)->nullable();
            $table->text('user_agent')->nullable();
            $table->boolean('succes')->default(true);
            
            $table->foreign('id_utilisateur')->references('id_utilisateur')->on('utilisateur');
        });

        // statistiques_ouvrage
        Schema::create('statistiques_ouvrage', function (Blueprint $table) {
             $table->string('isbn', 20)->primary();
             $table->integer('nombre_emprunts_total')->default(0);
             $table->integer('nombre_reservations_total')->default(0);
             $table->integer('nombre_avis')->default(0);
             $table->decimal('note_moyenne', 3, 2)->nullable();
             $table->date('dernier_emprunt')->nullable();
             $table->decimal('taux_disponibilite', 5, 2)->nullable();
             $table->timestamp('date_derniere_maj')->useCurrent();
             
             $table->foreign('isbn')->references('isbn')->on('ouvrage')->onDelete('cascade');
        });
        
        // Views
        DB::statement("
            CREATE OR REPLACE VIEW v_exemplaires_disponibles AS
            SELECT 
                s.id_succursale,
                s.nom AS nom_succursale,
                o.isbn,
                o.titre,
                COUNT(e.id_exemplaire) AS nombre_disponibles
            FROM succursale s
            JOIN exemplaire e ON s.id_succursale = e.id_succursale
            JOIN ouvrage o ON e.isbn = o.isbn
            WHERE e.etat = 'disponible'
            GROUP BY s.id_succursale, s.nom, o.isbn, o.titre;
        ");
        
        DB::statement("
            CREATE OR REPLACE VIEW v_emprunts_retard AS
            SELECT 
                em.id_emprunt,
                u.id_utilisateur,
                u.nom,
                u.prenom,
                u.email,
                o.titre,
                em.date_emprunt,
                em.date_retour_prevue,
                CURRENT_DATE - em.date_retour_prevue AS jours_retard,
                t.penalite_par_jour,
                (CURRENT_DATE - em.date_retour_prevue) * t.penalite_par_jour AS montant_penalite
            FROM emprunt em
            JOIN utilisateur u ON em.id_utilisateur = u.id_utilisateur
            JOIN type_utilisateur t ON u.id_type = t.id_type
            JOIN exemplaire ex ON em.id_exemplaire = ex.id_exemplaire
            JOIN ouvrage o ON ex.isbn = o.isbn
            WHERE em.statut = 'en_cours' 
              AND em.date_retour_prevue < CURRENT_DATE;
        ");
        
        DB::statement("
            CREATE OR REPLACE VIEW v_ouvrages_populaires AS
            SELECT 
                o.isbn,
                o.titre,
                o.annee_publication,
                COUNT(DISTINCT em.id_emprunt) AS nombre_emprunts,
                COUNT(DISTINCT r.id_reservation) AS nombre_reservations,
                AVG(a.note) AS note_moyenne,
                COUNT(DISTINCT a.id_avis) AS nombre_avis
            FROM ouvrage o
            LEFT JOIN exemplaire ex ON o.isbn = ex.isbn
            LEFT JOIN emprunt em ON ex.id_exemplaire = em.id_exemplaire
            LEFT JOIN reservation r ON o.isbn = r.isbn
            LEFT JOIN avis a ON o.isbn = a.isbn
            GROUP BY o.isbn, o.titre, o.annee_publication
            ORDER BY nombre_emprunts DESC;
        ");
        
        DB::statement("
            CREATE OR REPLACE VIEW v_dashboard_utilisateur AS
            SELECT 
                u.id_utilisateur,
                u.numero_carte,
                u.nom,
                u.prenom,
                u.email,
                t.nom_type,
                COUNT(DISTINCT CASE WHEN em.statut = 'en_cours' THEN em.id_emprunt END) AS emprunts_en_cours,
                COUNT(DISTINCT CASE WHEN em.statut = 'en_retard' THEN em.id_emprunt END) AS emprunts_en_retard,
                COUNT(DISTINCT r.id_reservation) AS reservations_actives,
                SUM(CASE WHEN p.statut_paiement = 'non_paye' THEN p.montant ELSE 0 END) AS penalites_non_payees
            FROM utilisateur u
            JOIN type_utilisateur t ON u.id_type = t.id_type
            LEFT JOIN emprunt em ON u.id_utilisateur = em.id_utilisateur
            LEFT JOIN reservation r ON u.id_utilisateur = r.id_utilisateur AND r.statut = 'en_attente'
            LEFT JOIN penalite p ON u.id_utilisateur = p.id_utilisateur
            GROUP BY u.id_utilisateur, u.numero_carte, u.nom, u.prenom, u.email, t.nom_type;
        ");

    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        // Drop views
        DB::statement('DROP VIEW IF EXISTS v_dashboard_utilisateur');
        DB::statement('DROP VIEW IF EXISTS v_ouvrages_populaires');
        DB::statement('DROP VIEW IF EXISTS v_emprunts_retard');
        DB::statement('DROP VIEW IF EXISTS v_exemplaires_disponibles');

        // Drop tables in reverse order of dependencies
        Schema::dropIfExists('statistiques_ouvrage');
        Schema::dropIfExists('historique_connexion');
        Schema::dropIfExists('notification');
        Schema::dropIfExists('avis');
        Schema::dropIfExists('ouvrage_categorie');
        Schema::dropIfExists('ouvrage_auteur');
        Schema::dropIfExists('penalite');
        Schema::dropIfExists('reservation');
        Schema::dropIfExists('emprunt');
        Schema::dropIfExists('exemplaire');
        Schema::dropIfExists('ouvrage');
        Schema::dropIfExists('editeur');
        Schema::dropIfExists('auteur');
        Schema::dropIfExists('categorie');
        Schema::dropIfExists('utilisateur');
        Schema::dropIfExists('succursale');
        Schema::dropIfExists('type_utilisateur');
    }
};
