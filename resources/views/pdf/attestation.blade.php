<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Attestation d'Inscription</title>
    <style>
        body { 
            font-family: 'Times New Roman', Times, serif;
            font-size: 14pt; 
            margin: 40px; 
            line-height: 1.5; 
            color: #000;
        }
        

        .header-table { 
            width: 100%; 
            text-align: center; 
            font-size: 11pt; 
            border-bottom: 2px solid #000; 
            padding-bottom: 15px; 
            margin-bottom: 40px; 
        }
        .header-table td { width: 50%; vertical-align: top; }
        
        .title { 
            text-align: center; 
            font-size: 22pt; 
            font-weight: bold; 
            text-decoration: underline; 
            margin: 40px 0; 
            letter-spacing: 2px;
        }
        
        .content { 
            text-align: justify; 
            margin-bottom: 40px; 
        }
        
        .student-info { 
            margin: 20px 0 20px 50px; 
        }
        .student-info p { 
            margin: 8px 0; 
        }
        
        .footer { 
            margin-top: 50px; 
            text-align: right; 
            padding-right: 20px;
        }
        
        .signature { 
            margin-top: 30px; 
            text-align: right; 
            font-weight: bold; 
            padding-right: 50px;
        }
    </style>
</head>
<body>

    <table class="header-table">
        <tr>
            <td>
                Université Hassan 1er<br>
                <strong>{{ $candidature->filiere->etablissement->nom }}</strong><br>
                Settat
            </td>
            <td>
                <strong>ROYAUME DU MAROC</strong><br>
                Ministère de l'Enseignement Supérieur, de la Recherche Scientifique et de l'Innovation
            </td>
        </tr>
    </table>

    <div class="title">ATTESTATION D'INSCRIPTION</div>

    <div class="content">
        <p>Le Doyen de la <strong>{{ $candidature->filiere->etablissement->nom }}</strong> atteste par la présente que l'étudiant(e) :</p>

        <div class="student-info">
            <p><strong>Nom et Prénom :</strong> {{ strtoupper($candidature->user->nom) }} {{ ucfirst($candidature->user->prenom) }}</p>
            <p><strong>Code Massar (CNE) :</strong> {{ $candidature->code_massar }}</p>
            
            {{-- Se tiveres o CIN e Data de nascimento na base de dados, é essencial adicionar num documento oficial --}}
            {{-- <p><strong>C.I.N :</strong> {{ $candidature->user->cin }}</p> --}}
            {{-- <p><strong>Date de Naissance :</strong> {{ \Carbon\Carbon::parse($candidature->user->date_naissance)->format('d/m/Y') }}</p> --}}
        </div>

        <p>Est régulièrement inscrit(e) dans notre établissement au titre de l'année universitaire <strong>{{ date('Y') }}/{{ date('Y')+1 }}</strong>, dans la formation suivante :</p>

        <div class="student-info">
            <p><strong>Filière :</strong> {{ $candidature->filiere->nom }}</p>
            {{-- Podes adicionar o Semestre ou nível se tiveres essa info na candidatura --}}
        </div>

        <p>La présente attestation est délivrée à l'intéressé(e) pour servir et valoir ce que de droit.</p>
    </div>

    <div class="footer">
        Fait à Settat, le {{ now()->format('d/m/Y') }}
    </div>

    <div class="signature">
        Le Doyen / Le Directeur<br>
        <span style="font-size: 10pt; font-weight: normal; font-style: italic;">(Cachet et Signature)</span>
    </div>

</body>
</html>