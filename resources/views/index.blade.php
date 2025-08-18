
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Trains</title>
    @vite(['resources/sass/app.scss', 'resources/js/app.js'])
</head>
<body class='bg-dark'>   
     <h1 class='mb-4 text-white text-center p-4'>Stazione treni</h1>
      <div class="container mt-3">

    <!-- tabella treni -->
   
        <table class="table">
  <thead class='table-primary p-3'>
    <tr>
      <th scope="col">Compagnia</th>
      <th scope="col">Codice treno</th>
      <th scope="col">Stazione partenza</th>
      <th scope="col">Stazione arrivo</th>
        <th scope="col">Orario partenza</th>
         <th scope="col">In orario</th>
          <th scope="col">Cancellato</th>
    </tr>
  </thead>
    @foreach($trains as $train)
   
  <tbody>
    <tr>
      <th scope="row">{{ $train->azienda }}</th>
      <td>{{ $train->codice_treno }}</td>
      <td>{{ $train->stazione_di_partenza }}</td>
      <td>{{ $train->stazione_di_arrivo }}</td>
           <td>{{ $train->orario_di_partenza }}</td>
     <td>{{ $train->in_orario ? 'Sì' : 'No' }}</td> 
      <td>{{ $train->cancellato ? 'Sì' : 'No' }}</td>
    </tr>
  </tbody>
@endforeach
</table>
     </div>

      
</body>
</html>