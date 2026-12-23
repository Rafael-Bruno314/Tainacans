<?php
/**
 * Exemplo de configuração — SEM credenciais reais.
 *
 * Para rodar a sua cópia:
 * 1) copie `wp-config-sample.php` (que já vem com o WordPress) para
 *    `wp-config.php` na raiz da SUA instalação;
 * 2) preencha DB_NAME, DB_USER, DB_PASSWORD e DB_HOST com os dados
 *    do seu banco;
 * 3) gere as chaves/salts em
 *    https://api.wordpress.org/secret-key/1.1/salt/ e cole no arquivo.
 *
 * O `wp-config.php` preenchido contém segredos e está no .gitignore:
 * ele nunca deve ser commitado. Código público, segredo local.
 */
define( 'DB_NAME', 'nome_do_seu_banco' );
define( 'DB_USER', 'seu_usuario' );
define( 'DB_PASSWORD', 'sua_senha' );
define( 'DB_HOST', 'localhost' );
