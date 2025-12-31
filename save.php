<?php
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    
    // Récupération sécurisée
    $nom = htmlspecialchars($_POST['nom']);
    $groupe = htmlspecialchars($_POST['groupe']);
    $filiere = htmlspecialchars($_POST['filiere']);
    $habitudes = htmlspecialchars($_POST['habitudes']);
    $solutions = htmlspecialchars($_POST['solutions']);
    $impact = htmlspecialchars($_POST['impact']);
    $date = date("d/m/Y H:i");

    // Gestion des checkboxes
    if(isset($_POST['problemes'])){
        $problemes = implode(", ", $_POST['problemes']); 
    } else {
        $problemes = "Rien signalé";
    }

    // Contenu du fichier texte
    $contenu = "--------------------------------------------------\n";
    $contenu .= "DATE      : $date\n";
    $contenu .= "ETUDIANT  : $nom ($groupe)\n";
    $contenu .= "FILIERE   : $filiere\n";
    $contenu .= "--------------------------------------------------\n";
    $contenu .= "[1] PROBLEMES : $problemes\n";
    $contenu .= "[2] HABITUDES : $habitudes\n";
    $contenu .= "[3] SYSTEME D : $solutions\n";
    $contenu .= "[4] SOUHAIT   : $impact\n";
    $contenu .= "--------------------------------------------------\n\n";

    // Dossier et écriture
    if (!is_dir("dossier_data")) { mkdir("dossier_data"); }
    $fichier = "dossier_data/reponses.txt";
    file_put_contents($fichier, $contenu, FILE_APPEND);

    // Page de succès moderne
    echo '
    <!DOCTYPE html>
    <html lang="fr">
    <head>
        <meta charset="UTF-8">
        <meta name="viewport" content="width=device-width, initial-scale=1.0">
        <title>Confirmation d\'Envoi</title>
        <style>
            @import url("https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap");

            :root {
                --primary: #2563eb;
                --primary-dark: #1e3a8a;
                --success: #10b981;
                --bg: #f8fafc;
                --surface: #ffffff;
                --text: #0f172a;
                --text-secondary: #475569;
                --border: #e2e8f0;
            }

            body {
                font-family: "Poppins", sans-serif;
                background-color: var(--bg);
                color: var(--text);
                margin: 0;
                display: flex;
                flex-direction: column;
                min-height: 100vh;
            }

            /* --- Header --- */
            header {
                background: var(--surface);
                border-bottom: 1px solid var(--border);
                padding: 15px 5%;
                display: flex;
                align-items: center;
                justify-content: space-between;
            }
            .brand {
                display: flex;
                align-items: center;
                gap: 15px;
                font-weight: 700;
                font-size: 20px;
                color: var(--primary-dark);
            }
            .brand-logo {
                width: 40px;
                height: 40px;
                background: var(--primary);
                border-radius: 8px;
                display: flex;
                align-items: center;
                justify-content: center;
                color: white;
                font-size: 20px;
            }

            /* --- Main Content --- */
            main {
                flex: 1;
                display: flex;
                justify-content: center;
                padding: 40px 20px;
            }

            .container {
                max-width: 800px;
                width: 100%;
                animation: slideIn 0.6s ease-out;
            }

            .success-banner {
                background: linear-gradient(135deg, #2563eb, #1e40af);
                border-radius: 16px;
                padding: 40px;
                color: white;
                text-align: center;
                margin-bottom: 30px;
                box-shadow: 0 10px 25px rgba(37, 99, 235, 0.2);
                position: relative;
                overflow: hidden;
            }
            
            /* Decorative circles */
            .circle {
                position: absolute;
                border-radius: 50%;
                background: rgba(255,255,255,0.1);
            }
            .c1 { width: 100px; height: 100px; top: -30px; left: -30px; }
            .c2 { width: 200px; height: 200px; bottom: -50px; right: -50px; }

            .success-icon {
                font-size: 48px;
                background: rgba(255,255,255,0.2);
                width: 80px;
                height: 80px;
                border-radius: 50%;
                display: inline-flex;
                align-items: center;
                justify-content: center;
                margin-bottom: 20px;
                backdrop-filter: blur(5px);
            }

            .success-banner h1 { margin: 0; font-size: 32px; font-weight: 600; }
            .success-banner p { opacity: 0.9; margin-top: 10px; font-size: 18px; }

            /* --- Receipt Card --- */
            .receipt-card {
                background: var(--surface);
                border: 1px solid var(--border);
                border-radius: 16px;
                padding: 0;
                overflow: hidden;
                box-shadow: 0 4px 6px -1px rgba(0, 0, 0, 0.05);
            }

            .receipt-header {
                background: #f1f5f9;
                padding: 15px 30px;
                border-bottom: 1px solid var(--border);
                display: flex;
                justify-content: space-between;
                align-items: center;
                color: var(--text-secondary);
                font-size: 14px;
                font-weight: 500;
            }

            .receipt-body {
                padding: 30px;
            }

            .info-grid {
                display: grid;
                grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
                gap: 25px;
                margin-bottom: 30px;
            }

            .info-item label {
                display: block;
                color: var(--text-secondary);
                font-size: 12px;
                text-transform: uppercase;
                letter-spacing: 0.5px;
                margin-bottom: 5px;
            }
            .info-item div {
                font-weight: 600;
                font-size: 16px;
                color: var(--text);
            }

            .full-width { grid-column: 1 / -1; }

            .response-box {
                background: #f8fafc;
                border: 1px dashed #cbd5e1;
                border-radius: 8px;
                padding: 15px;
                font-size: 15px;
                line-height: 1.6;
                color: #334155;
            }

            /* --- Actions --- */
            .actions {
                display: flex;
                justify-content: center;
                gap: 20px;
                margin-top: 40px;
            }

            .btn {
                padding: 12px 24px;
                border-radius: 8px;
                font-weight: 600;
                text-decoration: none;
                transition: all 0.2s;
                display: inline-flex;
                align-items: center;
                gap: 8px;
            }
            .btn-primary {
                background: var(--primary);
                color: white;
                box-shadow: 0 4px 10px rgba(37, 99, 235, 0.2);
            }
            .btn-primary:hover { transform: translateY(-2px); background: var(--primary-dark); }
            
            .btn-secondary {
                background: white;
                color: var(--text-secondary);
                border: 1px solid var(--border);
            }
            .btn-secondary:hover { background: #f1f5f9; }

            @keyframes slideIn {
                from { opacity: 0; transform: translateY(20px); }
                to { opacity: 1; transform: translateY(0); }
            }

            @media print {
                header, .actions, .success-banner { display: none; }
                body { background: white; }
                .receipt-card { border: none; box-shadow: none; }
                .container { max-width: 100%; margin: 0; padding: 0; }
            }
        </style>
    </head>
    <body>

        <header>
            <div class="brand">
                <div class="brand-logo">P</div>
                <span>Projet Form</span>
            </div>
            <div style="font-size: 14px; color: #64748b;">'.date("d/m/Y").'</div>
        </header>

        <main>
            <div class="container">
                
                <div class="success-banner">
                    <div class="circle c1"></div> <div class="circle c2"></div>
                    <div class="success-icon">✓</div>
                    <h1>Bien Reçu !</h1>
                    <p>Merci <strong>'.$nom.'</strong>, votre contribution a été enregistrée.</p>
                </div>

                <div class="receipt-card">
                    <div class="receipt-header">
                        <span>Reçu de soumission</span>
                        <span>#ID-'.rand(1000,9999).'</span>
                    </div>
                    <div class="receipt-body">
                        <div class="info-grid">
                            <div class="info-item">
                                <label>Groupe</label>
                                <div>'.$groupe.'</div>
                            </div>
                            <div class="info-item">
                                <label>Filière</label>
                                <div>'.$filiere.'</div>
                            </div>
                            
                            <div class="info-item full-width">
                                <label>Problèmes Signalés</label>
                                <div class="response-box" style="background: #eff6ff; border-color: #bfdbfe; color: #1e40af;">'.$problemes.'</div>
                            </div>

                            <div class="info-item full-width">
                                <label>Impact Souhaité</label>
                                <div class="response-box">'.$impact.'</div>
                            </div>
                        </div>
                        
                        <div style="border-top: 1px solid var(--border); padding-top: 20px; text-align: center; color: var(--text-secondary); font-size: 13px;">
                            Ce document confirme votre participation à l\'enquête de satisfaction.
                        </div>
                    </div>
                </div>

                <div class="actions">
                    <a href="index.html" class="btn btn-secondary">
                         ← Retour
                    </a>
                    <button onclick="window.print()" class="btn btn-primary">
                        🖨 Imprimer le reçu
                    </button>
                </div>

            </div>
        </main>
    </body>
    </html>
    ';

} else {
    header("Location: index.html");
}
?>