 <?php
 header("Access-Control-Allow-Origin: *");
?>
<script>
json=localStorage.getItem('jsondata');
document.write(json);
</script>