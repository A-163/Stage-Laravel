<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

use App\Models\Offre;

use App\Models\Etablissement;

use App\Models\Filiere;

use App\Models\Etudiant;

use App\Models\Niveau;

use App\Models\Candidature;

use App\Models\TypeStage;

use App\Models\Secteur;

use App\Models\Entreprise;

class Maincontroller extends Controller
{
    // Méthode pour Accueil
    public function index()
    {
        return view('index'); 
    }

    // Méthode pour Contactez-nous
    public function contact()
    {
        return view('contact'); 
    }

    // Methode pour Template
    public function template()
    {
        return view('templates.template'); 
    }

    public function etablissement()
    {
        // Récupérer les 10 premières ETABLISSEMENTS
    $etablissements = Etablissement::take(10)->get();

    // Passer la variable correctement à la vue
    return view('etablissement', compact('etablissements'));
    }

    public function etabdash()
{
    $etabdash = Etablissement::all(); // Par exemple, récupérez tous les établissements
    
    return view('etabdashboard', compact('etabdash'));
}

  public function oneetablissement(Request $request) // Utilise directement le paramètre $id de l'URL
  {
      $etablissement = Etablissement::findOrFail($request->id); // Cherche UNIQUEMENT l'établissement demandé

      return view('oneetablissement', compact('etablissement'));
  }

   public function oneetabdash(Request $request) // Utilise directement le paramètre $id de l'URL
  {
      $etabdash = Etablissement::findOrFail($request->id); // Cherche UNIQUEMENT l'établissement demandé

      return view('oneetabdashboard', compact('etabdash'));
  }

    // Page listant les titres des offres
    public function offres()
{
    // Récupérer les 10 premières offres
    $offres = Offre::take(10)->get();

    // Passer la variable correctement à la vue
    return view('offres', compact('offres'));
}

    public function offredash()
{
    $offredash = Offre::all(); // Par exemple, récupérez tous les offres
    
    return view('offredashboard', compact('offredash'));
}

    // Page affichant les détails d'une offre spécifique
    public function oneoffre(Request $request)
    {
         $offre = Offre::findorFail($request->id);

        return view('oneoffre', compact('offre')); 
  }

  public function oneoffredash(Request $request) // Utilise directement le paramètre $id de l'URL
  {
      $offredash = Offre::findOrFail($request->id); // Cherche UNIQUEMENT l'offre demandé

      return view('oneoffredashboard', compact('offredash'));
  }

  public function filiere()
{
    // Récupérer les filières (maximum 10)
    //$filieres = Filiere::take(10)->get()->toArray();
     $filieres = Filiere::all();

    // Retourner la vue filiere.blade.php avec les données
    return view('filiere', compact('filieres'));
}
  public function onefiliere(Request $request)
   {
    $filiere = Filiere::findorFail($request->id);

    $filieres=Filiere::find(1);
    $etablissement = $filieres->etablissement();

    return view('onefiliere', compact('filiere'));
   }

   public function etudiant()
{
    $etudiants = Etudiant::take(10)->get();
    return view('Etudiant', compact('etudiants')); // Attention à la casse ici
}

   public function oneetudiant(Request $request)
{
    // Trouver l'étudiant spécifique par ID
    $etudiant = Etudiant::findOrFail($request->id);

    // Exemple supplémentaire : récupérer la filière de cet étudiant
    $filiere = $etudiant->filiere;

    // Retourner la vue avec les données de l'étudiant
    return view('oneetudiant', compact('etudiant'));
}
   
    public function niveaux()
{
    // Récupérer les 10 premiers niveaux
    $niveaux = Niveau::take(10)->get();

    // Passer la variable correctement à la vue
    return view('niveaux', compact('niveaux'));
}

public function oneniveau(Request $request)
{
    // Trouver le niveau spécifique par ID
    $niveau = Niveau::findOrFail($request->id);

    // Exemple supplémentaire : récupérer toutes les filières associées à ce niveau
    $filieres = $niveau->filieres;

    // Retourner la vue avec les données du niveau
    return view('oneniveau', compact('niveau'));
}

    public function candidature()
{
    $candidatures = Candidature::with(['offre', 'etudiant'])->take(10)->get();
    return view('candidatures', compact('candidatures'));
}

public function onecandidature(Request $request)
{
    $candidature = Candidature::with(['offre', 'etudiant'])->findOrFail($request->id);
    return view('onecandidature', compact('candidature'));
}

    public function typestages()
{
    // Récupérer les 10 premiers types de stage
    $typeStages = TypeStage::take(10)->get();

    // Passer les données à la vue
    return view('typestages', compact('typeStages'));
}

    public function onetypestage(Request $request)
{
    // Trouver le type de stage spécifique par ID
    $typeStage = TypeStage::findOrFail($request->id);

    // Récupérer toutes les offres associées à ce type de stage
    $offres = $typeStage->offres;

    // Retourner la vue avec les données du type de stage
    return view('onetypestage', compact('typeStage'));
}

public function secteur()
{
    $secteurs = Secteur::take(10)->get(); // Récupérer les 10 premiers secteurs
    return view('secteurs', compact('secteurs'));
}

    public function onesecteur(Request $request)
{
    // Trouver le type de stage spécifique par ID
    $secteur = Secteur::findOrFail($request->id);

    // Récupérer toutes les offres associées à ce type de stage
    $offres = $secteur->offres;

    // Retourner la vue avec les données du type de stage
    return view('onesecteur', compact('secteur'));
}

public function entreprise()
{
    $entreprises = \App\Models\Entreprise::all();
    return view('entreprise', compact('entreprises'));
}
public function oneentreprise(Request $request)
{
    $entreprise = \App\Models\Entreprise::findOrFail($request->id);
    return view('oneentreprise', compact('entreprise'));
}

    public function utilisateur()
{
    $utilisateurs = Utilisateur::take(10)->get(); // Récupérer les 10 premiers utilisateurs
    return view('utilisateurs', compact('utilisateurs'));
}

    public function oneutilisateur(Request $request)
{
    $utilisateur = Utilisateur::findOrFail($request->id); // Trouver l'utilisateur spécifique
    return view('oneutilisateur', compact('utilisateur'));
}

    public function createEtablissement()
{
    return view('CreateEtablissement'); // Retourne la vue du formulaire

    //return view('filieres.create', compact('etablissements'));
}

    public function storeEtablissement(Request $request)
    {
        try {
            // Validation des données
            $validated = $request->validate([
                'nom' => 'required|string|max:255',
                'adresse' => 'required|string|max:255',
                'logo' => 'required|string|max:255',
                'contact' => ['required', 'regex:/^(+|69|68|67|65|62)\d{7}$/'],
                'ville' => 'required|string|max:100',
                'email' => 'required|email|max:255|unique:etablissements,email',
            ]);

            \App\Models\Etablissement::create($validated);

            return redirect()->route('etablissement')->with('success', 'Etablissement enregistré avec succès !');

        } catch (\Illuminate\Validation\ValidationException $e) {
            return redirect()->back()->withErrors($e->errors());
        }
    }

    public function editEtablissement(Etablissement $etablissement)
{
    return view('EditEtablissement', compact('etablissement'));
}

    public function updateEtablissement(Request $request, Etablissement $etablissement)
{
        $validated = $request->validate([
            'nom' => 'required|string|max:255',
            'adresse' => 'required|string|max:255',
            'logo' => 'required|string|max:255',
            'contact' => ['required', 'regex:/^(69|68|67|65|62)\d{7}$/'],
            'ville' => 'required|string|max:100',
            'email' => 'required|email|max:255|unique:etablissements,email,'.$etablissement->id,
        ]);
        // 2. Mise à jour (au lieu de create() comme dans store)
        $etablissement->update($validated);

    // 3. Redirection
    return redirect()->route('etablissement')->with('success', 'Établissement mis à jour avec succès !');
}
  
    public function destroyEtablissement(Etablissement $etablissement)
{
    $etablissement->delete();

    return redirect()->route('etablissement') ->with('success', 'Établissement supprimé avec succès !');
}

    public function createOffre()
    {
        return view('CreateOffre'); // Assurez-vous d'avoir ce fichier blade
    }

    public function storeOffre(Request $request)
    {
        // Validation des données
        $validated = $request->validate([
            'titre' => 'required|string|max:255',
            'description' => 'required|string',
            // Ajoutez ici les autres champs à valider
        ]);

        // Création de l'offre
        $offre = Offre::create($validated);

        // Redirection avec message de succès
        return redirect()->route('offres.index')->with('success', 'Offre créée avec succès!');
    }

    public function editOffre(Offre $offre)
{
    return view('EditOffre', compact('offre'));
}

public function updateOffre(Request $request, Offre $offre)
{
    $validated = $request->validate([
        'titre' => 'required|string|max:255',
        'description' => 'required|string',
        //'type_contrat' => 'required|string|in:CDI,CDD,Stage,Alternance',
        //'salaire' => 'nullable|string|max:100',
        //'date_publication' => 'required|date',
        //'date_expiration' => 'required|date|after:date_publication',
    ]);

    $offre->update($validated);

    return redirect()->route('offres.index')->with('success', 'Offre mise à jour avec succès !');
}

public function destroyOffre(Offre $offre)
{
    $offre->delete();

    return redirect()->route('offres.index')->with('success', 'Offre supprimée avec succès !');
}

    public function createSecteur()
{
    return view('CreateSecteur');
}

   public function storeSecteur(Request $request) 
{
    try {
        $validated = $request->validate([
            'libelle' => [
                'required',
                'string',
                'max:255',
                'regex:/^[A-Za-z]+$/', // Utilisation directe de regex pour valider
            ],
        ]);

        \App\Models\Secteur::create($validated);

        return redirect()->route('secteurs') ->with('success', 'Secteur creer avec succès !');

    } catch (\Illuminate\Validation\ValidationException $e) {
        return redirect()->back()->withErrors($e->errors());
    }
}

    public function editSecteur(Secteur $secteur)
{
    return view('EditSecteur', compact('secteur'));
}

    public function updateSecteur(Request $request, Secteur $secteur)
{
    try {
        $validated = $request->validate([
            'libelle' => [
                'required',
                'string',
                'max:255',
                'regex:/^[A-Za-z]+$/',
            ],
        ]);

        $secteur->update($validated);

        return redirect()->route('secteurs') ->with('success', 'Secteur mis à jour avec succès !');

    } catch (\Illuminate\Validation\ValidationException $e) {
        return redirect()->back()->withErrors($e->errors())->withInput();
    }
} 

    public function destroySecteur(Secteur $secteur)
{
    $secteur->delete();

    return redirect()->route('secteurs') ->with('success', 'Secteur supprimé avec succès !');
}

    public function createTypestage()
{
    return view('CreateTypestage');
}

    public function storeTypestage(Request $request)
    {
        try {
            // Validation des données
            $validated = $request->validate([
                'nom' => 'required|string|max:255',
                'description' => 'required|string|max:500', // Limite de 500 caractères pour la description
                'duree' => 'required|integer|min:1',
            ]);

            \App\Models\Typestage::create($validated);

        return redirect()->route('typestages')->with('success', 'Type de stage creer avec succès !');

        } catch (ValidationException $e) {
            return redirect()->back()->withErrors($e->errors());
        }
}

        public function editTypestage(Typestage $typestage)
{
           return view('EditTypestage', compact('typestage'));
}

        public function updateTypestage(Request $request, Typestage $typestage)
{
    try {
        $validated = $request->validate([
            'nom' => 'required|string|max:255',
            'description' => 'required|string|max:500',
            'duree' => 'required|integer|min:1',
        ]);

        $typestage->update($validated);

        return redirect()->route('typestages')->with('success', 'Type de stage mis à jour avec succès !');

    } catch (ValidationException $e) {
        return redirect()->back()->withErrors($e->errors())->withInput();
    }
}

    public function destroyTypestage(Typestage $typestage)
{
    $typestage->delete();

    return redirect()->route('typestages') ->with('success', 'Type de stage supprimé avec succès !');
}
    
    public function createFiliere()
{
    $etablissements = \App\Models\Etablissement::all(); // Récupère tous les établissements
    return view('CreateFiliere');
}

    public function storeFiliere(Request $request)
    {
            // Validation des données
            $validated = $request->validate([
                'nom' => 'required|string|max:255',
                'description' => 'required|string|max:500', 
                //'etablissement_id' => 'required|exists:etablissements,id',
            ]);

            \App\Models\Filiere::create($validated);

        return redirect()->route('filieres')->with('success', 'Filiere creer avec succès !');
    }

     public function editFiliere(Filiere $filiere)
{
           return view('EditFiliere', compact('filiere;z'));
}

        public function updateFiliere(Request $request, Filiere $filiere)
{
        $validated = $request->validate([
            'nom' => 'required|string|max:255',
            'description' => 'required|string|max:500',
        ]);

        $filiere->update($validated);

        return redirect()->route('filieres')->with('success', 'Filiere mis à jour avec succès !');
}

    public function destroyFiliere(Filiere $filiere)
{
    $filiere->delete();

    return redirect()->route('filieres') ->with('success', 'Filiere supprimé avec succès !');
}


    public function createNiveau()
{
    return view('CreateNiveau');
}
 
    public function storeNiveau(Request $request)
{
    try {
        $validated = $request->validate([
            'libelle' => [
                'required',
                'string',
                'max:255',
                'regex:/^[A-Za-z]+$/', // Utilisation directe de regex pour valider
            ],
        ]);

        \App\Models\Niveau::create($validated);

        return redirect()->route('niveaux')->with('success', 'Niveau creer avec succès !');

    } catch (\Illuminate\Validation\ValidationException $e) {
        return redirect()->back()->withErrors($e->errors());
    }       
}

public function editNiveau(Niveau $niveau)
{
    return view('EditNiveau', compact('niveau'));
}

public function updateNiveau(Request $request, Niveau $niveau)
{
    try {
        $validated = $request->validate([
            'libelle' => [
                'required',
                'string',
                'max:255',
                'regex:/^[A-Za-z]+$/',
            ],
        ]);

        $niveau->update($validated);

        return redirect()->route('niveaux')->with('success', 'Niveau mis à jour avec succès !');

    } catch (\Illuminate\Validation\ValidationException $e) {
        return redirect()->back()->withErrors($e->errors())->withInput();
    }
}  

    public function destroyNiveau(Niveau $niveau)
{
    $niveau->delete();

    return redirect()->route('niveaux') ->with('success', 'Niveau supprimé avec succès !');
}

    public function createEntreprise()
{
    return view('CreateEntreprise');
}

public function storeEntreprise(Request $request)
{
    //dd($request->all());

    $request->merge([
        'politique' => $request->politiques_concatenees
    ]);

    try {
        // Validation des champs
        $validated = $request->validate([
            'nom' => 'required|string|max:255',
            'adresse' => 'required|string|max:255',
            'description' => 'nullable|string',
            'ville' => 'required|string|max:100',
            'logo' => 'required|string|max:255',
            'slogan' => 'nullable|string|max:255',
            'email' => 'required|email|unique:entreprises,email|max:255',
            'contact' => ['required', 'regex:/^(69|68|67|65|62)\d{7}$/'],
            'politique' => 'required|string' // On valide directement la chaîne concaténée
    ]);

    $data = $request->except(['_token']);

    // 3. Enregistrement direct
    \App\Models\Entreprise::create($validated);
        
        return redirect()->route('entreprises')->with('success', 'Entreprise mise à jour avec succès !');

    } catch (\Illuminate\Validation\ValidationException $e) {
        return redirect()->back()->withErrors($e->errors());
    }
}
    public function editEntreprise(Entreprise $entreprise)
{
    return view('EditEntreprise', compact('entreprise'));
}

    public function updateEntreprise(Request $request, Entreprise $entreprise)
{
    try {
        $validated = $request->validate([
            'nom' => 'required|string|max:255',
            'adresse' => 'required|string|max:255',
            'description' => 'nullable|string',
            'ville' => 'required|string|max:100',
            'logo' => 'required|string|max:255',
            'slogan' => 'nullable|string|max:255',
            'email' => 'required|email|max:255|unique:entreprises,email,'.$entreprise->id,
            'contact' => ['required', 'regex:/^(69|68|67|65|62)\d{7}$/'],
            'politique' => 'nullable|array',
        ]);

        // Convertir politique en chaîne
        $politiqueArray = (array) $request->input('politique', []);
        $validated['politique'] = implode('; ', $politiqueArray); // Convertit le tableau en chaîne

        $entreprise->update($validated);

        return redirect()->route('entreprises')->with('success', 'Entreprise mise à jour avec succès !');

    } catch (\Illuminate\Validation\ValidationException $e) {
        return redirect()->back()->withErrors($e->errors())->withInput();
    } catch (\Exception $e) {
        \Log::error('Erreur lors de la mise à jour : ' . $e->getMessage());
        return redirect()->back()->with('error', 'Une erreur est survenue lors de la mise à jour');
    }
}

public function destroyEntreprise(Entreprise $entreprise)
{
    $entreprise->delete();

    return redirect()->route('entreprises') ->with('success', 'Entreprises supprimé avec succès !');
}

public function dashboard()
{
    return view('dashboard');
}
}


