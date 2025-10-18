<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@4.6.2/dist/css/bootstrap.min.css">

    <title>Document</title>
</head>
<body>
       <table class="table" style="width: 500px;">
    <thead>
      <tr>
        <th>Prenom</th>
        <th>Note</th>
      
      </tr>
    </thead>
    
    <tbody>
       <?php  
       include("test.php");
    foreach($notes as $k=>$val){
      echo "<tr>

        <td>$k</td>
        <td>$val</td>
       
      </tr>";
    }
     ?>
    </tbody>
     <?php 
     $maxi=max(array_values($notes));
     echo"<strong style='color:green'>La valeur maximale est:$maxi</strong><br>";
    $mini=min(array_values($notes));
     echo"<strong style='color:green'>La valeur maximale est:$mini</strong><br>";

     if(in_array(20,$notes)){
         echo"<strong style='color:green'>La note 20 existe</strong><br>";
   
     }
     else{
     echo"<strong style='color:green'>La note 20 n'existe pas</strong><br>";
   
     }
          echo"<strong style='color:green'>La moyenne est $Moyenne</strong><br>";

     ?>

  </table>





    
</body>
</html>