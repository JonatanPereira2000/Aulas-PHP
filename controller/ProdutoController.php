<?php

require_once "model/Produto.php";

use \model\Produto;

class ProdutoController{

    public function listarProdutos(){

        $produtos = [
            new Produto(1,"Produto A", 10.00),
            new Produto(2,"Produto B", 15.50),
            new Produto(3,"Produto C", 20.00),
            new Produto(4,"Produto D", 40.00)
        ];

        include "view/listadeprodutos.php";

    }

}