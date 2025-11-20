<?php
//basic variables       
$title= "Daylight";
$artist= "Taylor Swift";
$mood= "devoted";
$verseCount= 4;
$repeatChorus= 3;
$yearsDark= "20" * 1;
$lineNumber= "1";
$lineNumber += 5;


//word arrays
    $nouns= ["daylight", "love", "lines", "truth", "night", "smoke", "wolves", "town", "room"];
    $verbs= ["look", "think", "see", "became", "trusted", "ran", "stormed"];
    $adjectives= ["cruel", "unforgiven", "brighter", "golden"];


//song sections
//verses

    $verse1 = [
        "My {$nouns[1]} was as {$adjectives[0]} as the cities I lived in", 
        "Everyone looked worse in the light" ,
        "There are so many {$nouns[2]} that I've crossed {$adjectives[1]}", 
        "I'll tell you the {$nouns[3]} but never goodbye"];

    $chorus=[
        "I don't wanna {$verbs[0]} at anything else now that I saw you",
        "I don't wanna {$verbs[1]} of anything else now that I thought of you",
        "I've been sleepin' so long in a twenty-year dark {$nouns[4]}",
        "And now I {$verbs[2]} {$nouns[0]}, I only {$verbs[2]} {$nouns[0]}"];

    $verse2 = [
        "Luck of the draw only draws the unlucky",
        "And so I {$verbs[3]} the butt of the joke",
        "I wounded the good and I {$verbs[4]} the wicked",
        "Clearing the air, I breathed in the {$nouns[5]}",
        "Maybe you {$verbs[5]} with the {$nouns[6]} and refused to settle down",
        "Maybe I've stormed out of every single {$nouns[8]} in this {$nouns[7]}",
        "Threw out our cloaks and our daggers because it's morning now",
        "It's {$adjectives[2]} now, now"];

    $bridge=[
        "And I can still {$verbs[2]} it all (In my mind)",
        "All of you, all of me (Intertwined)",
        "I once believed {$nouns[1]} would be (Black and white)",
        "But it's {$adjectives[3]} (Golden)",
        "And I can still {$verbs[2]} it all (In my head)",
        "Back and forth from New York (Sneakin' in your bed)",
        "I once believed {$nouns[1]} would be (Burnin' red)",
        "But it's {$adjectives[3]}",
        "Like {$nouns[0]}, like {$nouns[0]}",
        "Like {$nouns[0]}, {$nouns[0]}"];

    $ending=[
        "Like daylight",
        "It's golden like daylight",
        "You gotta step into the daylight and let it go",
        "Just let it go, let it go"];
//concatenation
    $fullTitle= $title . " - " . $artist;
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <style>
    body{
        
        font-family: Arial;
        background-image: url("bgpic.jpg");
        background-size: cover;
        background-repeat: no-repeat;
        background-position: center;
        background-attachment: fixed;
        padding: 20px;

    }

    h1{
        color: #d88a00;
        margin-bottom: 20px;
        background: rgba(255, 255, 255, 0.75);   
        border-radius: 12px;
        padding: 15px 20px;
        box-shadow: 0 4px 10px rgba(0,0,0,0.2);  
    }

    .section{
        margin-bottom: 20px;
        background: rgba(255, 255, 255, 0.75);   
        border-radius: 12px;
        padding: 15px 20px;
        box-shadow: 0 4px 10px rgba(0,0,0,0.2);  
    }

    .line{
        margin: 3px;
    }
    </style>    
</head>

<!--to output the lyrics-->
<body>
<h1><?php echo $fullTitle; ?></h1>
<p><i>Mood of the song: <?php echo $mood; ?></i></p>

<div class="section">
    <h2>Verse 1</h2>
    <?php foreach ($verse1 as $line) { echo "<div class='line'>$line</div>"; } ?>
</div>       

<div class="section">
    <h2>Chorus (<?php echo $repeatChorus ?>x)</h2>
    <?php
        for ($i = 0; $i < $repeatChorus; $i++){
            foreach ($chorus as $line){
                echo "<div class='line'>$line</div>";
            }
            echo "<br>";
        }    
        
    ?>
<div class="section">
    <h2>Verse 2</h2>
    <?php foreach ($verse2 as $line) { echo "<div class='line'>$line</div>"; } ?>
</div>    

<div class="section">
    <h2>Bridge</h2>
    <?php foreach ($bridge as $line) { echo "<div class='line'>$line</div>"; } ?>
</div>    

<div class="section">
    <h2>Final Chorus</h2>
    <?php foreach ($verse2 as $line) { echo "<div class='line'>$line</div>"; } ?>
</div>    

<div class="section">
    <h2>Ending </h2>
    <?php foreach ($verse2 as $line) { echo "<div class='line'>$line</div>"; } ?>
</div>    
    
</body>
</html>