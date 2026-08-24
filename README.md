# Madeira & Cia - Promoção de Aniversário

## Sobre o projeto

Este projeto foi desenvolvido como atividade prática de programação web. A proposta é criar um formulário para uma promoção de aniversário da empresa Madeira & Cia Ltda., aplicando descontos diferentes de acordo com a forma de pagamento.

## Tecnologias utilizadas

- HTML5
- CSS3
- PHP

## Regras da promoção

- Depósito: 10% de desconto
- Boleto: 8% de desconto
- Cartão de crédito: sem desconto

## Arquivos

- `index.html`: formulário para entrada dos dados.
- `style.css`: estilos e layout das páginas.
- `processa.php`: recebe os dados, calcula o desconto e apresenta o resultado.

## Testes realizados

Para conferir os cálculos, utilizei uma compra de R$ 1.000,00:

- Depósito: desconto de R$ 100,00 e valor final de R$ 900,00.
- Boleto: desconto de R$ 80,00 e valor final de R$ 920,00.
- Cartão de crédito: desconto de R$ 0,00 e valor final de R$ 1.000,00.

## Observação

O projeto foi desenvolvido para ser executado em um ambiente com suporte a PHP, como o XAMPP. O arquivo `processa.php` precisa ser executado pelo servidor Apache; não funciona corretamente abrindo o arquivo PHP diretamente pelo navegador.
