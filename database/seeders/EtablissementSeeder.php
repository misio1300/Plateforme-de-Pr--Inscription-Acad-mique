<?php

namespace Database\Seeders;

use App\Models\Etablissement;
use Illuminate\Database\Seeder;

class EtablissementSeeder extends Seeder
{
    public function run(): void
    {
        $data = [
            // ==========================================
            // 1. FSJES Settat
            // ==========================================
            [
                'nom' => 'Faculté des Sciences Juridiques et Politiques Settat',
                'code' => 'FSJP',
                'logo' => 'https://preinscription.uh1.ac.ma/preinscription/logo/t%C3%A9l%C3%A9chargement.png',
                'filieres' => [
                    [
                        'nom' => 'Licence en Droit Privé (Français)',
                        'programme' => [
                            "Semestre 1" => ["Introduction aux sciences juridiques", "Introduction au droit musulman", "Introduction à la science politique", "Introduction aux relations internationales", "Méthodologie du travail universitaire", "Langues et Terminologie I", "Digital and Soft Skills I"],
                            "Semestre 2" => ["Théorie générale des obligations", "Droit commercial fondamental", "Droit pénal général", "Organisation administrative", "Droit international public", "Langues et Terminologie II", "Digital and Soft Skills II"],
                            "Semestre 3" => ["Droit social", "Droit de la famille", "Droit budgétaire", "Responsabilité civile", "Droit des sociétés", "Action administrative"],
                            "Semestre 4" => ["Droit pénal spécial", "Droit fiscal", "Instruments de paiement et de crédit", "Droits de l'Homme et libertés publiques", "Organisation judiciaire", "Droit de la propriété intellectuelle"],
                            "Semestre 5" => ["Droit des contrats nommés", "Droit des assurances", "Droit foncier", "Droit bancaire", "Criminologie", "Droit des affaires"],
                            "Semestre 6" => ["Procédure civile", "Procédure pénale", "Droit international privé", "Droit des successions", "Projet de Fin d'Études (PFE) / Stage"]
                        ]
                    ],
                    [
                        'nom' => 'Licence en Droit Public (Français)',
                        'programme' => [
                            "Semestre 1" => ["Introduction aux sciences juridiques", "Introduction au droit musulman", "Introduction à la science politique", "Introduction aux relations internationales", "Méthodologie du travail universitaire", "Langues et Terminologie I", "Digital and Soft Skills I"],
                            "Semestre 2" => ["Théorie générale des obligations", "Droit commercial fondamental", "Droit pénal général", "Organisation administrative", "Droit international public", "Langues et Terminologie II", "Digital and Soft Skills II"],
                            "Semestre 3" => ["Droit constitutionnel", "Droit administratif", "Finances publiques", "Régimes politiques", "Histoire des idées politiques", "Droit international public approfondi"],
                            "Semestre 4" => ["Contentieux administratif", "Droit des collectivités territoriales", "Politiques publiques", "Droits de l'Homme et libertés publiques", "Organisation judiciaire", "Droit parlementaire"],
                            "Semestre 5" => ["Histoire de l'État", "Droit de l'urbanisme et aménagement", "Relations internationales approfondies", "Droit électoral", "Sociologie politique", "Grands services publics"],
                            "Semestre 6" => ["Droit diplomatique et consulaire", "Droit des marchés publics", "Droit de l'environnement", "Géopolitique", "Projet de Fin d'Études (PFE) / Stage"]
                        ]
                    ]
                ]
            ],

            // ==========================================
            // 2. FST Settat
            // ==========================================
            [
                'nom' => 'Faculté des Sciences et Techniques de Settat',
                'code' => 'FSTS',
                'logo' => 'https://preinscription.uh1.ac.ma/preinscription/logo/fstsettat.couleur-min.png',
                'filieres' => [
                    [
                        'nom' => 'Génie Informatique (GI)',
                        'programme' => [
                            "Semestre 1 (Tronc Commun GI)" => ["Algorithmique et Structures de Données I", "Architecture des Ordinateurs", "Analyse Mathématique pour l'Informatique", "Algèbre Linéaire et Géométrie", "Électronique Numérique et Circuits", "Langues et Techniques de Communication I", "Digital and Soft Skills I"],
                            "Semestre 2 (Tronc Commun GI)" => ["Algorithmique et Programmation en Langage C", "Structures de Données Avancées", "Systèmes d'Exploitation (Concepts fondamentaux)", "Analyse Numérique et Probabilités", "Physique pour l'Informatique (Ondes et Signal)", "Langues et Techniques de Communication II", "Digital and Soft Skills II"],
                            "Semestre 3 (Tronc Commun GI)" => ["Programmation Orientée Objet (C++/Java)", "Bases de Données Relationnelles (SQL)", "Réseaux Informatiques (Modèle OSI et TCP/IP)", "Systèmes d'Exploitation Avancés (Linux/Unix)", "Mathématiques Discrètes et Théorie des Graphes", "Culture de l'Entreprise et Management"],
                            "Semestre 4 (Tronc Commun GI)" => ["Conception et Analyse des Algorithmes", "Génie Logiciel et Modélisation UML", "Développement Web Client-Side (HTML/CSS/JavaScript)", "Systèmes d'Information et Administration de BD", "Recherche Opérationnelle et Optimisation", "Droit Informatique, Éthique et Cybersécurité"],
                            "Semestre 5 (Spécialisation GI)" => ["Développement Web Full-Stack et Frameworks", "Développement Mobile (Android/iOS)", "Sécurité des Systèmes d'Information et Cryptographie", "Introduction à l'Intelligence Artificielle et Machine Learning", "Administration Réseaux et Services Cloud", "Gestion de Projets Informatiques (Agile/Scrum)"],
                            "Semestre 6 (Spécialisation GI)" => ["Ingénierie des Données et Introduction au Big Data", "Projet Intégré en Génie Informatique", "Projet de Fin d'Études (PFE) / Stage en Entreprise"]
                        ]
                    ],
                    [
                        'nom' => 'Génie Électrique (GE)',
                        'programme' => [
                            "Semestre 1 (Tronc Commun GE)" => ["Circuits Électriques et Linéaires", "Électronique Analogique Fondamentale", "Algorithmique et Programmation C", "Analyse Mathématique pour l'Ingénieur", "Algèbre Linéaire et Calcul Matriciel", "Langues et Techniques de Communication I", "Digital and Soft Skills I"],
                            "Semestre 2 (Tronc Commun GE)" => ["Électronique Numérique et Logique Combinatoire", "Électromagnétisme et Applications", "Signaux et Systèmes Linéaires", "Analyse Numérique et Probabilités", "Informatique pour l'Ingénieur (Python/Matlab)", "Langues et Techniques de Communication II", "Digital and Soft Skills II"],
                            "Semestre 3 (Tronc Commun GE)" => ["Fonctions de l'Électronique Avancée", "Automatique Linéaire et Asservissement", "Machines Électriques (Transformateurs et DC)", "Mesures Électriques et Instrumentation", "Thermodynamique Transfert Thermique", "Culture de l'Entreprise et Management"],
                            "Semestre 4 (Tronc Commun GE)" => ["Électronique de Puissance (Conversion statique)", "Microcontrôleurs et Systèmes Embarqués", "Machines à Courant Alternatif (Synchrone/Asynchrone)", "Réseaux Électriques Basse Tension", "Traitement Numérique du Signal", "Hygiène, Sécurité et Environnement (HSE)"],
                            "Semestre 5 (Spécialisation GE)" => ["Automates Programmables Industriels (API) et SCADA", "Énergies Renouvelables (Solaire et Éolien)", "Régulation Industrielle et Robotique", "Actionneurs Électriques et Commande Numérique", "Réseaux Informatiques Industriels", "Gestion de Projets et Maintenance Industrielle"],
                            "Semestre 6 (Spécialisation GE)" => ["Smart Grids et Efficacité Énergétique", "Projet Intégré en Génie Électrique", "Projet de Fin d'Études (PFE) / Stage en Entreprise"]
                        ]
                    ],
                    [
                        'nom' => 'Génie Mécanique (GM)',
                        'programme' => [
                            "Semestre 1 (Tronc Commun GM)" => ["Mécanique du Point et du Solide Indéformable", "Dessin Technique et Lecture de Plans", "Analyse Mathématique pour l'Ingénieur", "Algèbre Linéaire et Calcul Matriciel", "Algorithmique et Programmation pour l'Ingénieur", "Langues et Techniques de Communication I", "Digital and Soft Skills I"],
                            "Semestre 2 (Tronc Commun GM)" => ["Résistance des Matériaux (RDM) I", "Science et Métallurgie des Matériaux", "Thermodynamique Technique", "Analyse Numérique et Probabilités", "Conception Assistée par Ordinateur (CAO/SolidWorks)", "Langues et Techniques de Communication II", "Digital and Soft Skills II"],
                            "Semestre 3 (Tronc Commun GM)" => ["Résistance des Matériaux (RDM) II", "Mécanique des Fluides Incompressibles", "Procédés de Fabrication (Usinage et Fonderie)", "Théorie des Mécanismes et Guidages", "Électricité Industrielle et Actionneurs", "Culture de l'Entreprise et Management"],
                            "Semestre 4 (Tronc Commun GM)" => ["Cinématique et Dynamique des Systèmes", "Construction Mécanique et Organes de Machines", "Transfert Thermique et Échangeurs", "Métrologie Dimensionnelle et Contrôle Qualité", "Automatique et Systèmes Asservis", "Hygiène, Sécurité et Environnement (HSE)"],
                            "Semestre 5 (Spécialisation GM)" => ["Fabrication Assistée par Ordinateur (FAO) et CNC", "Calcul des Structures par Éléments Finis (Abaqus/Ansys)", "Systèmes Hydrauliques et Pneumatiques", "Maintenance Industrielle et GMAO", "Dynamique des Vibrations Mécaniques", "Gestion de la Production (GPAO) et Projets"],
                            "Semestre 6 (Spécialisation GM)" => ["Éco-conception et Nouveaux Matériaux", "Projet Intégré en Génie Mécanique", "Projet de Fin d'Études (PFE) / Stage en Entreprise"]
                        ]
                    ],
                    [
                        'nom' => 'Génie des Procédés (GP)',
                        'programme' => [
                            "Semestre 1 (Tronc Commun GP)" => ["Chimie Générale (Atomistique et Thermochimie)", "Mécanique du Point et Optique", "Analyse Mathématique pour l'Ingénieur", "Algèbre Linéaire et Outils Matriciels", "Algorithmique et Programmation C", "Langues et Techniques de Communication I", "Digital and Soft Skills I"],
                            "Semestre 2 (Tronc Commun GP)" => ["Chimie en Solution et Équilibres", "Thermodynamique Chimique et Physique", "Électricité et Électromagnétisme", "Analyse Numérique et Probabilités", "Informatique pour l'Ingénieur (Python)", "Langues et Techniques de Communication II", "Digital and Soft Skills II"],
                            "Semestre 3 (Tronc Commun GP)" => ["Chimie Organique Fonctions et Réactions", "Cinétique Chimique et Catalyse", "Mécanique des Fluides pour Procédés", "Génie de la Réaction Chimique (Réacteurs Homogènes)", "Bilans de Matière et d'Énergie", "Culture de l'Entreprise et Management"],
                            "Semestre 4 (Tronc Commun GP)" => ["Opérations Unitaires I (Distillation et Extraction)", "Transfert de Chaleur et Échangeurs", "Chimie Analytique et Méthodes d'Analyse", "Régulation et Instrumentation Industrielle", "Corrosion et Protection des Matériaux", "Hygiène, Sécurité et Environnement (HSE)"],
                            "Semestre 5 (Spécialisation GP)" => ["Opérations Unitaires II (Filtration, Séchage, Cristallisation)", "Simulation et Optimisation des Procédés (Aspen/ProSim)", "Traitement des Eaux et des Effluents Industriels", "Valorisation des Phosphates et Matériaux", "Génie de la Réaction Hétérogène", "Gestion de Projets et Maintenance Industrielle"],
                            "Semestre 6 (Spécialisation GP)" => ["Éco-procédés et Énergie Verte", "Projet Intégré en Génie des Procédés", "Projet de Fin d'Études (PFE) / Stage en Entreprise"]
                        ]
                    ],
                    [
                        'nom' => 'Génie Biomédical (GBM)',
                        'programme' => [
                            "Semestre 1 (Tronc Commun GBM)" => ["Anatomie et Physiologie Humaine pour l'Ingénieur", "Circuits Électriques et Mesures", "Chimie Générale et Biochimie", "Analyse Mathématique Fondamentale", "Algorithmique et Programmation C", "Langues et Techniques de Communication I", "Digital and Soft Skills I"],
                            "Semestre 2 (Tronc Commun GBM)" => ["Électronique Analogique Fondamentale", "Physique des Ondes et Optique", "Algèbre Linéaire et Calcul Matriciel", "Analyse Numérique et Probabilités", "Informatique Appliquée (Python/Matlab)", "Langues et Techniques de Communication II", "Digital and Soft Skills II"],
                            "Semestre 3 (Tronc Commun GBM)" => ["Électronique Numérique et Systèmes Logiques", "Signaux et Systèmes en Biomédecine", "Capteurs Médicaux et Instrumentation", "Biophysique et Rayonnements", "Microcontrôleurs et Architecture des Cartes", "Culture de l'Entreprise et Management"],
                            "Semestre 4 (Tronc Commun GBM)" => ["Traitement du Signal Biologique (EEG, ECG)", "Maintenance des Équipements Biomédicaux I", "Électronique de Puissance et Actionneurs", "Bases de Données Hospitalières (SQL)", "Normes de Sécurité et Qualité en Milieu Hospitalier", "Hygiène, Sécurité et Environnement (HSE)"],
                            "Semestre 5 (Spécialisation GBM)" => ["Imagerie Médicale (Scanner, IRM, Échographie)", "Traitement Numérique des Images Médicales", "Maintenance des Équipements Biomédicaux II (Lourds)", "Systèmes d'Information Hospitaliers (SIH) et DICOM", "Biomatériaux et Prothèses", "Gestion de Projets et Marchés Publics Hospitaliers"],
                            "Semestre 6 (Spécialisation GBM)" => ["Télémédecine et Santé Digitale (IoT)", "Projet Intégré en Génie Biomédical", "Projet de Fin d'Études (PFE) / Stage Obligatoire"]
                        ]
                    ],
                    [
                        'nom' => 'Sciences des Données et Big Data (SDBD)',
                        'programme' => [
                            "Semestre 1 (Tronc Commun SDBD)" => ["Algorithmique et Programmation Structurée (C)", "Analyse Mathématique 1 (Suites et Fonctions)", "Algèbre Linéaire et Espaces Vectoriels", "Architecture des Ordinateurs et Systèmes d'Exploitation", "Bases de la Statistique Descriptive", "Langues et Techniques de Communication I", "Digital and Soft Skills I"],
                            "Semestre 2 (Tronc Commun SDBD)" => ["Structures de Données Linéaires et Avancées", "Analyse Mathématique 2 (Calcul Intégral)", "Algèbre 2 (Matrices et Déterminants)", "Probabilités Univariées et Linéarité", "Introduction à la Culture de Données et Python", "Langues et Techniques de Communication II", "Digital and Soft Skills II"],
                            "Semestre 3 (Tronc Commun SDBD)" => ["Programmation Orientée Objet (Java)", "Bases de Données Relationnelles et SQL", "Statistique Inférentielle et Estimation", "Analyse de Données Exploratoire", "Optimisation Mathématique et Recherche Opérationnelle", "Environnement Économique et Management"],
                            "Semestre 4 (Tronc Commun SDBD)" => ["Conception des Systèmes d'Information (UML)", "Réseaux et Protocoles Internet", "Modèles de Régression et Économétrie", "Bases de Données NoSQL (MongoDB, Neo4j)", "Algorithmes de Graphes et Applications", "Droit du Numérique et Protection des Données (RGPD)"],
                            "Semestre 5 (Spécialisation SDBD)" => ["Introduction au Machine Learning (Scikit-Learn)", "Écosystème Big Data (Hadoop, Spark)", "Business Intelligence et Data Warehousing", "Développement Web et APIs pour la Data", "Visualisation de Données et Dashboarding (PowerBI/Tableau)", "Gestion de Projets Data et Méthodes Agiles"],
                            "Semestre 6 (Spécialisation SDBD)" => ["Deep Learning et Traitement d'Images / NLP (Introduction)", "Projet Intégré en Data Science", "Projet de Fin d'Études (PFE) / Stage en Entreprise"]
                        ]
                    ]
                ]
            ],

            // ==========================================
            // 3. FLASH Settat
            // ==========================================
            [
                'nom' => 'Faculté des Langues, Arts et Sciences Humaines',
                'code' => 'FLASH',
                'logo' => 'https://preinscription.uh1.ac.ma/preinscription/logo/Logo-FLASH-Settat-faculty-01-scaled.jpg',
                'filieres' => [
                    [
                        'nom' => 'Études Anglaises: Logistique et Communication',
                        'programme' => [
                            "Semestre 1" => ["Reading Comprehension and Précis", "Paragraph Writing", "Spoken English and Phonetics", "Grammar I", "Introduction to Literature", "Langue et Communication (Français)", "Digital and Soft Skills I"],
                            "Semestre 2" => ["Composition Writing", "Reading and Text Analysis", "Oral Communication and Debate", "Grammar II", "Introduction to Culture and Society", "Langue et Communication II", "Digital and Soft Skills II"],
                            "Semestre 3" => ["Public Speaking and Rhetoric", "Advanced Composition", "Introduction to Linguistics", "British Literature and Culture", "Introduction to Media Studies", "Culture de l'Entreprise et Management"],
                            "Semestre 4" => ["Intercultural Communication", "American Literature and Culture", "Syntax and Semantics", "English for Business and Economics", "Translation (Arabic/English/French)", "Introduction to Public Relations"],
                            "Semestre 5 (Option: Communication & Business)" => ["Professional Communication & Copywriting", "Digital Marketing and Social Media", "Media and International Relations", "Human Resources & Organizational Behavior", "Event Management and Logistics", "Methodology of Research and Projet"],
                            "Semestre 6 (Option: Communication & Business)" => ["Crisis Communication & PR", "Corporate Governance and Ethics", "Projet de Fin d'Études (PFE) / Stage Obligatoire"]
                        ]
                    ],
                    [
                        'nom' => 'Sciences de l\'Information et Communication',
                        'programme' => [
                            "Semestre 1" => ["Introduction aux Sciences de l'Information et de la Communication", "Histoire des Médias et de la Presse", "Théories de la Communication et de l'Information", "Techniques de l'Expression Écrite et Journalistique", "Langues Étrangères Appliquées I (Anglais/Espagnol)", "Méthodologie du Travail Universitaire", "Digital and Soft Skills I"],
                            "Semestre 2" => ["Droit de l'Information et Déontologie des Médias", "Techniques de l'Expression Orale et Interview", "Communication Publique et Politique", "Sociologie des Médias et de l'Opinion Publique", "Langues Étrangères Appliquées II", "Introduction à l'Économie des Médias", "Digital and Soft Skills II"],
                            "Semestre 3" => ["Écriture Journalistique (Presse Écrite et Électronique)", "Introduction à la Production Audiovisuelle", "Communication Institutionnelle et d'Entreprise", "Techniques de Rédaction Web et SEO", "Infographie et Design Graphique (Photoshop/Illustrator)", "Culture de l'Entreprise et Stratégie"],
                            "Semestre 4" => ["Relations Publiques et Relations Presse", "Journalisme Radio et Télévision", "Gestion des Médias Sociaux et Communautés (Community Management)", "Photographie Journalistique et Traitement d'Image", "Analyse de Contenu et Sémiologie de l'Image", "Droit d'Auteur et Propriété Intellectuelle"],
                            "Semestre 5" => ["Stratégie de Communication Digitale", "Production de Contenus Audiovisuels et Montage (Premiere/Final Cut)", "Communication de Crise et E-Réputation", "Marketing Médias et Publicité", "Méthodologie de Recherche en Communication", "Management des Agences de Communication"],
                            "Semestre 6" => ["Événementiel et Logistique de Communication", "Projet Média Intégré (Création d'un journal/WebTV/Campagne)", "Projet de Fin d'Études (PFE) / Stage Professionnel"]
                        ]
                    ],
                    [
                        'nom' => 'Accompagnement Social et Médiation',
                        'programme' => [
                            "Semestre 1" => ["Introduction à la Sociologie Générale", "Introduction à la Psychologie Sociale", "Droits Humains et Cadre Juridique Social", "Techniques d'Expression et de Communication I", "Méthodologie du Travail Universitaire", "Langues Étrangères Appliquées I", "Digital and Soft Skills I"],
                            "Semestre 2" => ["Sociologie de la Famille et du Genre", "Psychologie du Développement et Vulnérabilité", "Institutions et Politiques Sociales au Maroc", "Techniques d'Expression et de Communication II", "Initiation à la Recherche Terrain (Observation)", "Langues Étrangères Appliquées II", "Digital and Soft Skills II"],
                            "Semestre 3" => ["Concepts et Théories de la Médiation Sociale", "Droit de la Famille (Moudawana) et Statut Personnel", "Techniques de Négociation et Gestion des Conflits", "Sociologie de l'Exclusion et de la Pauvreté", "Économie Sociale et Solidaire", "Outils Informatiques pour les Sciences Sociales"],
                            "Semestre 4" => ["Méthodes d'Intervention Sociale (Individuelle et Collective)", "Droit du Travail et Protection Sociale", "Communication Interpersonnelle et Écoute Active", "Gestion du Stress et Dynamique des Groupes", "Approches Interculturelles en Médiation", "Statistiques Appliquées aux Sciences Humaines"],
                            "Semestre 5" => ["Conception et Conduite de Projets Sociaux", "Médiation Familiale, Scolaire et Communautaire", "Accompagnement Spécifique (Handicap, Enfance, Personnes Âgées)", "Management des Organisations Non Gouvernementales (ONG)", "Techniques d'Enquête et Analyse de Données Qualitatives", "Déontologie et Éthique de l'Intervention Sociale"],
                            "Semestre 6" => ["Évaluation des Politiques et Programmes Sociaux", "Ateliers Pratiques et Études de Cas en Médiation", "Projet de Fin d'Études (PFE) / Stage Professionnel Encadré"]
                        ]
                    ],
                    [
                        'nom' => 'Études Françaises (Langue, Littérature et Culture)',
                        'programme' => [
                            "Semestre 1" => ["Grammaire Normative I (Syntaxe et Morphologie)", "Initiation aux Genres Littéraires (Récit et Poésie)", "Phonétique Articulatoire et Orthographe", "Typologie des Textes Littéraires", "Histoire des Idées et de l'Art (Moyen Âge au XVIIe)", "Langue Étrangère Appliquée I (Anglais)", "Digital and Soft Skills I"],
                            "Semestre 2" => ["Grammaire Normative II", "Initiation au Texte Dramatique (Théâtre)", "Lexicologie et Sémantique", "Production Écrite et Techniques de Résumé", "Histoire des Idées et de l'Art (XVIIIe et XIXe)", "Langue Étrangère Appliquée II (Anglais)", "Digital and Soft Skills II"],
                            "Semestre 3" => ["Littérature Française du XVIIe et XVIIIe siècles", "Introduction à la Linguistique Générale", "Littérature Maghrébine d'Expression Française", "Techniques de l'Expression Orale et Débat", "Histoire et Civilisation du Maroc", "Outils TICE et Enseignement"],
                            "Semestre 4" => ["Littérature Française du XIXe siècle (Réalisme et Romantisme)", "Stylistique de l'Expression Écrite", "Initiation à la Traduction (Arabe/Français/Arabe)", "Approches Critiques du Texte Littéraire", "Sémiologie de l'Image et des Médias", "Introduction aux Sciences de l'Éducation"],
                            "Semestre 5 (Option: Littérature et Enseignement)" => ["Littérature Française du XXe siècle et Contemporaine", "Didactique du Français Langue Étrangère (FLE)", "Théories Littéraires et Esthétique", "Théories de la Réception et Lecture", "Sociolinguistique et Variétés du Français", "Méthodologie de la Recherche Universitaire"],
                            "Semestre 6 (Option: Littérature et Enseignement)" => ["Littérature Comparée et Interculturalité", "Analyse du Discours Littéraire et Médiatique", "Projet de Fin d'Études (PFE) / Stage Pédagogique"]
                        ]
                    ]
                ]
            ],

            // ==========================================
            // 4. FEG Settat
            // ==========================================
            [
                'nom' => 'Faculté d\'Économie et de Gestion',
                'code' => 'FEG',
                'logo' => 'https://preinscription.uh1.ac.ma/preinscription/logo/cropped-cropped-LOGO-FEG.png',
                'filieres' => [
                    [
                        'nom' => 'Sciences Économiques et Gestion (Option: Gestion)',
                        'programme' => [
                            "Semestre 1 (Tronc Commun EG)" => ["Introduction aux Sciences Économiques", "Microéconomie I (Comportement du consommateur)", "Macroéconomie I (Fondements et agrégats)", "Comptabilité Générale I", "Mathématiques I (Analyse et Algèbre linéaire)", "Langues et Techniques de Communication I", "Digital and Soft Skills I"],
                            "Semestre 2 (Tronc Commun EG)" => ["Microéconomie II (Structures de marché)", "Macroéconomie II (Équilibres et politiques)", "Comptabilité Générale II", "Management Général (Théories des organisations)", "Mathématiques II (Calcul matriciel et financier)", "Langues et Techniques de Communication II", "Digital and Soft Skills II"],
                            "Semestre 3 (Tronc Commun EG)" => ["Économie Monétaire et Financière I", "Comptabilité Analytique de Gestion", "Marketing de Base", "Probabilités et Échantillonnage", "Droit des Affaires", "Systèmes d'Information de Gestion (Excel appliqué)"],
                            "Semestre 4 (Tronc Commun EG)" => ["Économie Monétaire et Financière II", "Analyse Financière de l'Entreprise", "Gestion des Ressources Humaines (Introduction)", "Statistiques Inférentielles", "Droit Fiscal et Fiscalité de l'Entreprise", "Informatique de Gestion et Algorithmique"],
                            "Semestre 5 (Option: Sciences de Gestion)" => ["Gestion Financière et Choix d'Investissement", "Marketing Stratégique et Opérationnel", "Gestion de Production et Logistique", "Comptabilité des Sociétés", "Audit Général et Contrôle de Gestion", "Méthodologie de Recherche en Gestion"],
                            "Semestre 6 (Option: Sciences de Gestion)" => ["Stratégie de l'Entreprise (Management Stratégique)", "Fiscalité Approfondie et Droit Commercial", "Entrepreneuriat et Création de Startups", "Projet de Fin d'Études (PFE) / Stage Professionnel"]
                        ]
                    ],
                    [
                        'nom' => 'Sciences Économiques (Option: Économie et Finance)',
                        'programme' => [
                            "Semestre 1 (Tronc Commun EG)" => ["Introduction aux Sciences Économiques", "Microéconomie I (Comportement du consommateur)", "Macroéconomie I (Fondements et agrégats)", "Comptabilité Générale I", "Mathématiques I (Analyse et Algèbre linéaire)", "Langues et Techniques de Communication I", "Digital and Soft Skills I"],
                            "Semestre 2 (Tronc Commun EG)" => ["Microéconomie II (Structures de marché)", "Macroéconomie II (Équilibres et politiques)", "Comptabilité Générale II", "Management Général (Théories des organisations)", "Mathématiques II (Calcul matriciel et financier)", "Langues et Techniques de Communication II", "Digital and Soft Skills II"],
                            "Semestre 3 (Tronc Commun EG)" => ["Économie Monétaire et Financière I", "Comptabilité Analytique de Gestion", "Marketing de Base", "Probabilités et Échantillonnage", "Droit des Affaires", "Systèmes d'Information de Gestion (Excel appliqué)"],
                            "Semestre 4 (Tronc Commun EG)" => ["Économie Monétaire et Financière II", "Analyse Financière de l'Entreprise", "Gestion des Ressources Humaines (Introduction)", "Statistiques Inférentielles", "Droit Fiscal et Fiscalité de l'Entreprise", "Informatique de Gestion et Algorithmique"],
                            "Semestre 5 (Option: Économie et Finance)" => ["Économétrie (Modélisation statistique)", "Histoire de la Pensée Économique", "Finances Publiques et Politiques Budgétaires", "Économie Internationale (Commerce et Échanges)", "Analyse de Conjoncture et Croissance Économique", "Méthodologie de Recherche en Économie"],
                            "Semestre 6 (Option: Économie et Finance)" => ["Économie Financière et Marchés de Capitaux", "Économie de Développement et Mondialisation", "Théorie des Jeux et Décisions Économiques", "Projet de Fin d'Études (PFE) / Stage en Analyse Économique"]
                        ]
                    ]
                ]
            ],

            // ==========================================
            // 5. ENCG Settat
            // ==========================================
            [
                'nom' => 'École Nationale de Commerce et de Gestion',
                'code' => 'ENCG',
                'logo' => 'https://preinscription.uh1.ac.ma/preinscription/logo/ENCG.jfif',
                'filieres' => [
                    [
                        'nom' => 'Gestion (Sciences de Gestion)',
                        'programme' => [
                            "Semestre 1 (Tronc Commun)" => ["Introduction au Management et Théorie des Organisations", "Microéconomie (Comportement des agents)", "Comptabilité Générale : Fondements et Concepts", "Mathématiques Appliquées à la Gestion", "Initiation à l'Informatique et Bureautique", "Langues et Techniques de Expression et Communication I", "Soft Skills et Culture Digitale I"],
                            "Semestre 2 (Tronc Commun)" => ["Macroéconomie et Environnement International", "Comptabilité Générale : Opérations Courantes et Inventaire", "Statistiques Descriptives et Probabilités", "Droit Public et Introduction au Droit des Affaires", "Histoire des Faits Économiques et Sociaux", "Langues et Techniques de Expression et Communication II", "Soft Skills et Culture Digitale II"],
                            "Semestre 3 (Tronc Commun)" => ["Marketing de Base (Concepts Fondamentaux)", "Comptabilité Analytique de Gestion", "Mathématiques Financières", "Droit des Sociétés et Fiscalité de l'Entreprise", "Algorithmique et Systèmes d'Information de Gestion", "Langues Appliquées aux Affaires I"],
                            "Semestre 4 (Tronc Commun)" => ["Analyse Financière et Diagnostic de l'Entreprise", "Comportement Organisationnel et GRH", "Recherche Commerciale et Études de Marché", "Économie Monétaire et Systèmes Financiers", "Statistiques Inférentielles et Échantillonnage", "Langues Appliquées aux Affaires II"],
                            "Semestre 5 (Filière Sciences de Gestion)" => ["Gestion Financière à Long Terme (Investissement et Financement)", "Contrôle de Gestion et Budgétisation", "Comptabilité des Sociétés et Normes Comptables", "Marketing Stratégique et Management de la Marque", "Gestion de Production et Logistique (SMC)", "Droit Commercial et Droit du Travail"],
                            "Semestre 6 (Filière Sciences de Gestion)" => ["Audit Général et Approche par les Risques", "Fiscalité Approfondie et Optimisation", "Analyse de Données et Économétrie Appliquée", "Entrepreneuriat et Plan d'Affaires (Business Plan)", "Stage d'Approfondissement Co-encadré (Rapport de Stage)"]
                        ]
                    ],
                    [
                        'nom' => 'Commerce (Filière Commerce)',
                        'programme' => [
                            "Semestre 1 (Tronc Commun)" => ["Introduction au Management et Théorie des Organisations", "Microéconomie (Comportement des agents)", "Comptabilité Générale : Fondements et Concepts", "Mathématiques Appliquées à la Gestion", "Initiation à l'Informatique et Bureautique", "Langues et Techniques de Expression et Communication I", "Soft Skills et Culture Digitale I"],
                            "Semestre 2 (Tronc Commun)" => ["Macroéconomie et Environnement International", "Comptabilité Générale : Opérations Courantes et Inventaire", "Statistiques Descriptives et Probabilités", "Droit Public et Introduction au Droit des Affaires", "Histoire des Faits Économiques et Sociaux", "Langues et Techniques de Expression et Communication II", "Soft Skills et Culture Digitale II"],
                            "Semestre 3 (Tronc Commun)" => ["Marketing de Base (Concepts Fondamentaux)", "Comptabilité Analytique de Gestion", "Mathématiques Financières", "Droit des Sociétés et Fiscalité de l'Entreprise", "Algorithmique et Systèmes d'Information de Gestion", "Langues Appliquées aux Affaires I"],
                            "Semestre 4 (Tronc Commun)" => ["Analyse Financière et Diagnostic de l'Entreprise", "Comportement Organisationnel et GRH", "Recherche Commerciale et Études de Marché", "Économie Monétaire et Systèmes Financiers", "Statistiques Inférentielles et Échantillonnage", "Langues Appliquées aux Affaires II"],
                            "Semestre 5 (Filière Commerce)" => ["Marketing Stratégique et Politique de Produit", "Comportement du Consommateur et Neuromarketing", "Commerce International et Techniques Export (Incoterms)", "Gestion de la Force de Vente et Négociation Commerciale", "Marketing des Services et B2B", "Droit de la Consommation et de la Concurrence"],
                            "Semestre 6 (Filière Commerce)" => ["Communication Publicitaire et Stratégie Média", "Marketing Digital et Management du E-Commerce", "Distribution, Merchandising et Supply Chain", "Études de Marché Approfondies et Data Analytics", "Stage d'Approfondissement Co-encadré (Rapport de Stage)"]
                        ]
                    ],
                    [
                        'nom' => 'Management des Ressources Humaines (MRH)',
                        'programme' => [
                            "Semestre 1 (Tronc Commun)" => ["Introduction au Management et Théorie des Organisations", "Microéconomie (Comportement des agents)", "Comptabilité Générale : Fondements et Concepts", "Mathématiques Appliquées à la Gestion", "Initiation à l'Informatique et Bureautique", "Langues et Techniques de Expression et Communication I", "Soft Skills et Culture Digitale I"],
                            "Semestre 2 (Tronc Commun)" => ["Macroéconomie et Environnement International", "Comptabilité Générale : Opérations Courantes et Inventaire", "Statistiques Descriptives et Probabilités", "Droit Public et Introduction au Droit des Affaires", "Histoire des Faits Économiques et Sociaux", "Langues et Techniques de Expression et Communication II", "Soft Skills et Culture Digitale II"],
                            "Semestre 3 (Tronc Commun)" => ["Marketing de Base (Concepts Fondamentaux)", "Comptabilité Analytique de Gestion", "Mathématiques Financières", "Droit des Sociétés et Fiscalité de l'Entreprise", "Algorithmique et Systèmes d'Information de Gestion", "Langues Appliquées aux Affaires I"],
                            "Semestre 4 (Tronc Commun)" => ["Analyse Financière et Diagnostic de l'Entreprise", "Comportement Organisationnel et GRH", "Recherche Commerciale et Études de Marché", "Économie Monétaire et Systèmes Financiers", "Statistiques Inférentielles et Échantillonnage", "Langues Appliquées aux Affaires II"],
                            "Semestre 5 (Filière Ressources Humaines)" => ["Gestion Stratégique des Ressources Humaines", "Recrutement, Sourcing et Marque Employeur", "Ingénierie de la Formation et Développement des Compétences", "Droit du Travail Approfondi et Relations Sociales", "Psychologie du Travail et Ergonomie", "Systèmes de Rémunération et Masse Salariale"],
                            "Semestre 6 (Filière Ressources Humaines)" => ["Audit Social et Pilotage de la Performance RH", "Management Interculturel et Conduite du Changement", "Systèmes d'Information des RH (SIRH) et Data RH", "Communication Interne et Gestion des Conflits", "Stage d'Approfondissement Co-encadré (Rapport de Stage)"]
                        ]
                    ],
                    [
                        'nom' => 'Management Logistique et du Commerce International (MLCI)',
                        'programme' => [
                            "Semestre 1 (Tronc Commun)" => ["Introduction au Management et Théorie des Organisations", "Microéconomie (Comportement des agents)", "Comptabilité Générale : Fondements et Concepts", "Mathématiques Appliquées à la Gestion", "Initiation à l'Informatique et Bureautique", "Langues et Techniques de Expression et Communication I", "Soft Skills et Culture Digitale I"],
                            "Semestre 2 (Tronc Commun)" => ["Macroéconomie et Environnement International", "Comptabilité Générale : Opérations Courantes et Inventaire", "Statistiques Descriptives et Probabilités", "Droit Public et Introduction au Droit des Affaires", "Histoire des Faits Économiques et Sociaux", "Langues et Techniques de Expression et Communication II", "Soft Skills et Culture Digitale II"],
                            "Semestre 3 (Tronc Commun)" => ["Marketing de Base (Concepts Fondamentaux)", "Comptabilité Analytique de Gestion", "Mathématiques Financières", "Droit des Sociétés et Fiscalité de l'Entreprise", "Algorithmique et Systèmes d'Information de Gestion", "Langues Appliquées aux Affaires I"],
                            "Semestre 4 (Tronc Commun)" => ["Analyse Financière et Diagnostic de l'Entreprise", "Comportement Organisationnel et GRH", "Recherche Commerciale et Études de Marché", "Économie Monétaire et Systèmes Financiers", "Statistiques Inférentielles et Échantillonnage", "Langues Appliquées aux Affaires II"],
                            "Semestre 5 (Filière Logistique et Commerce International)" => ["Fondements de la Supply Chain Management", "Techniques du Commerce International (Incoterms, Douanes)", "Gestion des Stocks et des Entrepôts", "Économie de Transport et Transport International", "Gestion des Achats et Approvisionnements", "Droit Commercial et des Transports"],
                            "Semestre 6 (Filière Logistique et Commerce International)" => ["Pilotage des Flux et Planification (MRP/ERP)", "Logistique de Distribution et E-Logistique", "Systèmes d'Information Logistiques (SIL)", "Management de la Qualité et Green Logistics", "Stage d'Approfondissement Co-encadré (Rapport de Stage)"]
                        ]
                    ]
                ]
            ]
        ];

        foreach ($data as $etablissementData) {
            $filieres = $etablissementData['filieres'];
            unset($etablissementData['filieres']);

            $etablissement = Etablissement::updateOrCreate(
                ['code' => $etablissementData['code']],
                $etablissementData
            );

            foreach ($filieres as $filiereData) {
                $etablissement->filieres()->updateOrCreate(
                    ['nom' => $filiereData['nom']],
                    [
                        'programme' => $filiereData['programme'],
                        'est_actif' => true
                    ]
                );
            }
        }
    }
}
