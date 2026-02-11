<script>
//0 corresponde a janeiro, 1 a fevereiro e assim por diante
today=new Date();
var cmas=new Date(today.getFullYear(), 04, 31);
if (today.getMonth()==04 && today.getDate()>31) 
{
cmas.setFullYear(cmas.getFullYear()+0); 
}  
var one_day=1000*60*60*24;
var rmg = (Math.ceil((cmas.getTime()-today.getTime())/(one_day));

</script>