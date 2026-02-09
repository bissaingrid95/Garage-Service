@extends('templates.layout')

@section('content')
<form action="" method="post">
   @csrf
   <div>
     <label for="nom">Nom</label>
    <input type="text"name="nom" id="nom" placeholder="saisir le nom">
   </div>

   <div>
     <label for="prénom">Prénom</label>
    <input type="text"name="prénom" id="prénom" placeholder="saisir le prénom">
   </div>

   <div>
     <label for="specialite">Spécialité</label>

    <select class="form-select" name="specialite" aria-label="Default select example">
        <option selected>Open this select menu</option>
         <option value="1">technicien_automobile</option>
        <option value="2">technicien_electronique</option>
        <option value="3">technicien_scanner</option>
        <option value="4">technicien_polyvalent</option>
        <option value="5">technicien_informatique</option>
</select>

   </div>
   <button type="submit">soumettre</button>

</form>
@endsection


