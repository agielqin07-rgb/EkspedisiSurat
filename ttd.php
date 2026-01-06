<canvas id="canvas" width="300" height="150"
style="border:1px solid"></canvas><br>
<button onclick="save()">Simpan TTD</button>

<script>
let c=document.getElementById("canvas");
let ctx=c.getContext("2d");
let draw=false;
c.onmousedown=()=>draw=true;
c.onmouseup=()=>draw=false;
c.onmousemove=e=>{
 if(draw){
  ctx.lineTo(e.offsetX,e.offsetY);
  ctx.stroke();
 }
}
function save(){
 let img=c.toDataURL();
 fetch("simpan_ttd.php?id=<?= $_GET['id'] ?>",{
  method:"POST",
  body:img
 }).then(()=>location.href="dashboard.php");
}
</script>
