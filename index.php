
<!-- echo vs print  -->

<?php 

echo "hello"; // echo shodo output a dekhai. but kono value return kore na. tai atake variable a store kora jai na.
echo "<br>";
print "hello"; //print output a show kore and akta value return kore. so, atake variable a store kora jai.
echo "<br>";

//print k variable store a kora with function
$test = print ("Hellooo"); // 1 value return kore
echo "<br>";
echo $test;


echo "<br>";

echo "Hello,", " I", " am", " Rana" ; //echo a onek golo value ba arrguments likha jai

echo "<br>"; //for a break
echo "<h1> Masud Rana </h1>";  //kono html k output a show korte hole ""  double quatation er modde rakhte hoy

echo "<br>";
echo "<h2 class=\"text-danger\"> Masud Rana </h2>";  // jodi html er modde claas with double quatation thake , tahole ata error dekhabe. ajonno class er double quatation er age back slash (\) use korte hobe or html a '' single quatation use korte hobe.

echo "<br>";
echo '<h2 class="text-danger"> Masud Rana </h2>';  //html a '' single quatation use
?> 


<?php 

    $name = "Raj";

    echo "<h1>$name</h1>"; // html er tag er modde variable rekhe o output pawa jai

?>