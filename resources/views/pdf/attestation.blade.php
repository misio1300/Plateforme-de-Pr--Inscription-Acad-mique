<style>
    body { font-family: sans-serif; }
    .header { text-align: center; border-bottom: 2px solid #333; padding-bottom: 10px; }
    .content { margin-top: 30px; }
    .stamp { margin-top: 50px; text-align: right; font-style: italic; }
</style>
<div class="header">
    <h1>ATTESTATION DE DÉPÔT DE DOSSIER</h1>
    <p>{{ $candidature->filiere->etablissement->nom }}</p>
</div>
<div class="content">
    <p>Je soussigné, Monsieur le Directeur, atteste que le candidat :</p>
    <p><strong>Nom & Prénom :</strong> {{ $candidature->user->nom }} {{ $candidature->user->prenom }}</p>
    <p><strong>Code Massar :</strong> {{ $candidature->code_massar }}</p>
    <p><strong>Filière :</strong> {{ $candidature->filiere->nom }}</p>
    <p>A déposé son dossier avec succès le {{ $candidature->date_soumission }}.</p>
</div>
<div class="stamp">Généré le {{ $date }}</div>