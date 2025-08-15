<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
    <?php
        echo "minha primeira classe<br>";
        class Produto {
          public $nome;
          public $marca;
        }

        $p1 = new Produto();
        $p1->nome = "Detergente";
        $p1->marca = "Limpol";
        echo "Produto->Detergente";
        //var_dump($p1;)
        

        $p1 = new Produto();
        $p1->nome = "Bucha";
        $p1->marca = "Sabão";
        echo "Marca->Detergente";
        //var_dump($p1);<br>

        $p1 = new Produto();
        $p1->nome = "Bucha";
        $p1->marca = "Marca";
        echo "p2->Marca";
        //var_dump($p1);<br><br>

        $p1 = new Produto();
        $p1->nome = "Prato";
        $p1->marca = "Nix";
        echo "p3->Ype";
        //var_dump($p1);<br><br>

        $p1 = new Produto();
        $p1->nome = "Prato";
        $p1->marca = "Nix";
        echo "p4->Quantidade";
        //var_dump($p1);<br><br>

        $p1 = new Produto();
        $p1->nome = "Prato";
        $p1->marca = "Nix";
        echo "p5->17";
        //var_dump($p1);<br><br>

        ?>
</body>
</html>