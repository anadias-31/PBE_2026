<?php
class ItemPedido {
    private $produto;
    private $quantidade;
    private $observacao;

    public function __construct($produto, $quantidade, $observacao) {

        $this->produto = $produto;
        $this->quantidade = $quantidade;
        $this->observacao = $observacao;

    }

    public function getProduto() {
        return $this->produto;
    }

    public function getQuantidade() {
        return $this->quantidade;
    }

    public function getObservacao() {
        return $this->observacao;
    }

    public function definirPreco() {
        if ($this->produto == "Hambúrguer") {
            return 25;
        } elseif ($this->produto == "Batata frita") {
            return 12;
        } elseif ($this->produto == "Refrigerante") {
            return 8;
        } else {
            return 15;
        }
    }

    public function calcularSubtotal() {
        return $this->definirPreco() * $this->quantidade;
    }

    public function salvar() {
        $_SESSION["pedido"][] = [
            "produto" => $this->getProduto(),
            "quantidade" => $this->getQuantidade(),
            "observacao" => $this->getObservacao(),
            "preco" => $this->definirPreco(),
            "subtotal" => $this->calcularSubtotal()
        ];
    }
}

?>
