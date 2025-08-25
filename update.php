<?php

session_start();
include 'db.php';
include 'navbar.php';

if($_SERVER['REQUEST_METHOD'] == 'POST'){
 
      $phone_number=$_POST['phone_number'];
    $position=$_POST['position'];
    $city_from=$_POST['city_from'];
    $city_to=$_POST['city_to'];
    $departure_day=$_POST['departure_day'];
     $departure_time=$_POST['departure_time'];
        $id=$_POST['id'];

        $sql="update xogta set phone_number='$phone_number',city_from='$city_from',position='$position',city_to='$city_to',departure_day='$departure_day',departure_time='$departure_time' where id=$id";

        if($result=$conn->query($sql)){
            header("location:admin.php");
        }

       
}else{

    $id=$_GET['id'];
    $result=$conn->query("select * from xogta where id=$id");
    $row=$result->fetch_assoc();


}


?>


<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>

<h1>Update Page</h1>

 <form action="" method="post">

                         <label for="" class="form-label fw-bold">Gali Numberkaaga</label>
                         
                         <div class="input-group">
                            <input type="hidden" name="id" value="<?php echo $row['id'] ?>">
                            <span class="input-group-text">+25290</span>
                            <input type="text" class="form-control" name="phone_number" value="<?php echo $row['phone_number'] ?>">
                           
                         </div>


                          <label for="position" class="form-label fw-bold">Booska aad Rabto</label>
                            <select name="position" id="" class="form-control">
                                <option value="kursi_hore" <?php if($row['position'] == 'kursi_hore') echo  'selected';?>>Kursi hore-$35</option>
                                <option value="kursi_dhexe" <?php if($row['position'] == 'kursi_dhexe') echo 'selected';?>>Kursi dhexe-$25</option>
                                <option value="kursi_dambe" <?php if($row['position'] == 'kursi_dambe') echo 'selected';?>>Kursi dambe-$20</option>
                                
                            </select>

                         <label for="" class="form-label fw-bold"> Dooro Magaalada aad Ka safrayso</label>
                        <select class="form-control mb-3" name="city_from">
                            <option value="Garowe" <?php if($row['city_from'] == 'Garowe') echo 'selected';?>>Garowe</option>
                           <option value="Bosaso" <?php if($row['city_from'] == 'Bosaso') echo 'selected';?>>Bosaso</option>
                            <option value="Qardho" <?php if($row['city_from'] == 'Qardho') echo 'selected';?>>Qardho</option>
                           <option value="Galkacyo" <?php if($row['city_from'] == 'Galkacyo') echo 'selected';?>>Galkacyo</option>
                        </select> 
                           
                        <label for="" class="form-label fw-bold"> Dooro Magaalada aad U safrayso</label>
                         <select class="form-control mb-3" name="city_to">Dooro Magaalada aad ka safrayso
                             <option value="Galkacyo" <?php if($row['city_to'] == 'Galkacyo') echo 'selected';?>>Galkacyo</option>
                            <option value="Bosaso" <?php if($row['city_to'] == 'Bosaso') echo 'selected';?>>Bosaso</option>
                            <option value="Qardho" <?php if($row['city_to'] == 'Qardho') echo 'selected';?>>Qardho</option>
                           <option value="Garowe" <?php if($row['city_to'] == 'Garowe') echo 'selected';?>>Garowe</option>
                        </select>

                        <div class="row g-3">
                            <div class="col-lg-6 col-md-12 col-sm-12">
                               <label for="" class="form-label fw-bold">Maalinta Aad Baxayso</label>
                               <select class="form-control" name="departure_day">
                                
                                <option value="Sabti" <?php if($row['departure_day'] == 'Sabti') echo 'selected';?>>Sabti</option>
                                 <option value="Axad" <?php if($row['departure_day'] == 'Axad') echo 'selected';?>>Axad</option>
                                  <option value="Isniin" <?php if($row['departure_day'] == 'Isniin') echo 'selected';?>>Isniin</option>
                                   <option value="Talaado" <?php if($row['departure_day'] == 'Talaado') echo 'selected';?>>Talaado</option>
                                    <option value="Arbaco" <?php if($row['departure_day'] == 'Arbaco') echo 'selected';?>>Arbaco</option>
                                     <option value="Khamiis" <?php if($row['departure_day'] == 'Khamiis') echo 'selected';?>>Khamiis</option>
                                      <option value="Jimce" <?php if($row['departure_day'] == 'Jimce') echo 'selected';?>>Jimce</option>
                               </select>

                            </div>
                              <div class="col-lg-6 col-md-12 col-sm-12">
                               <label for="" class="form-label fw-bold">Wakhtiga Aad Baxayso</label>

                               <select class="form-control" name="departure_time">
                               
                               <option value="Birimo" <?php if($row['departure_time'] == 'Birimo') echo 'selected';?>>Birimada ama Gaariga Koowaad</option>
                                  <option value="Sugunto" <?php if($row['departure_time'] == 'Sugunto') echo 'selected';?>>Suguntada ama Gaariga Labaad</option>
                                  
                               </select>
                               

                            </div>
                            

                        </div>

                      <button type="submit" class="btn btn-warning fw-bold mt-3">Update ku Samee</button>
                         
                    </form>
    
</body>
</html>