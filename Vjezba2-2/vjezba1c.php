<?php
$naslov = "PHP Dokument - vježba 1c";
$autor = "Kristijan Mlinar";
$phpText = "Ova stranica nastavlja vježbu 1b i služi za uvježbavanje varijabli, ispisa i osnovnog CSS-a";
$linkInfo = "https://hr.wikipedia.org/wiki/PHP";
$linkNatrag = "vjezba1b.php";
$btnTekst = "Saznajte više o PHP-u";
$btnNatragTekst = "Natrag na vježba 1b";

?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>

    <style>
        :root{
            
            --bg:  #313338;/*tamna pozadina stranice */
            --card: #ffffff; /*bijeli sadržajni blok */
            --text: #000000; /* tamni tekst */
            --muted: #333845; /*-sivi sekundarni tekst */
            --accent: #0034b6; /*primarna boja za naglaske i gumb */
        }

        *{
            box-sizing: border-box;
        }

        body{
            font-family: system-ui, -apple-system, "Segoe UI", Roboto, sans-serif;
            font-size: 16px;
            line-height: 1.6;
            
            margin: 0;
            background: var(--bg);
            color: var(--text);
        }
        h1{
            font-size: 2rem;
            margin-top: 0;
            margin-bottom: 14px;            
        }
        p{
            margin-bottom: 14px;
            line-height: 1.6;
        }

        footer{
            font-size: 0.9rem;
            color: var(--muted);
        }


        .wrap{
            width: 100%;
            max-width: 720px;
            margin: 48px auto;
            background: var(--card);
            padding: 32px;
            border-radius: 16px;
            box-shadow: 0 10px 30px rgba(0, 0, 0, .08);
        }
        .btn{
            display: inline-block;
            padding: 10px 16px;
            border: 1px solid var(--accent);
            border-radius: 10px;
            text-decoration: none;
            background: #ffffff00;
            color: var(--accent);

        }
        
        .btn:hover{
            background: var(--accent);
            color: #fff;
        }

        .btn:focus-visible{
            outline: 3px solid var(--accent);
        }

        .btn:active{
            opacity: 0.5;
        }

        a{
            color: var(--text);
            text-decoration: none;
            
        }
        a:hover{
            text-decoration: underline;
        }
        
    </style>
</head>
<body>
    
<!--Glavni kontejner -->

<div class="wrap">


    <h1><?php echo "$naslov" ?></h1>
    <p>Ovu stranicu izradio je <strong><?php echo "$autor" ?></strong></p>
    <p> <?php echo "$phpText" ?> </p>

    <a href="<?php echo "$linkInfo"?>"target="_blank">
        <button class="btn"> <?php echo "$btnTekst" ?> </button>
    </a>

    <a href="<?php echo "$linkNatrag"?>" >
        <button class="btn"> <?php echo "$btnNatragTekst" ?> </button>
    </a>


<footer>
    <p>@ 2026 - Demo za PHP</p>
</footer>

</div>

<!-- Ime datoteke: vjezba1c.php-->

</body>
</html>