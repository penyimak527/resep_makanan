<!-- 
<php
if ($database) {
    foreach ($database as $key) {
        # code...
        ?>
<div class="card m-2" style="width: 15rem;" href="<= base_url('halutama/info')?>">
    <img src="<= base_url('images/')?><php echo $key-> gambar?>" class="card-img-top" alt="<php echo $key-> gambar?>">
    <div class="card-body">
    <h4><php echo $key-> nama_makanan?></h4>
    <p class="card-text"><php echo $key-> deskripsi_singkat?></p>
  </div>
</div>

        <php
    }
}
?> -->




<script src="https://code.jquery.com/jquery-3.7.1.slim.min.js" integrity="sha256-kmHvs0B+OpCW5GVHUNjv9rOmY0IvSIRcf7zGUDTDQM8=" crossorigin="anonymous"></script>
<script>
    var jsphp =  <?php echo $datab; ?>;
console.log(jsphp);

</script>

