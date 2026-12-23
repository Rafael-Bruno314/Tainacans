# Tainacans — conjuntos expositivos de modelos científicos analógicos

Acervo digital de conjuntos expositivos de modelos científicos analógicos, fotografados pelo Prof. Dr. Alexandre Ferry para fins acadêmicos.

O projeto fez parte de uma **iniciação científica realizada em 2018**, na linha de estudos sobre analogias, metáforas e modelos na educação em ciência e tecnologia: registrar exposições museais de modelos analógicos e disponibilizar esse material para estudo e divulgação científica.

> **Nota:** projeto histórico/arquivado. O WordPress aqui dentro é a instalação da época, mantida como registro — não é uma instalação atualizada nem recomendada para subir em servidor hoje sem atualizar tudo antes.

## 📂 Estrutura do Projeto

- `Pos-Tainacan/` – Estrutura em WordPress com o plugin *Tainacan*, contendo as imagens após processamento gráfico (edições realizadas no Photoshop).

## 🔧 Tecnologias Utilizadas

- [WordPress](https://br.wordpress.org/)
- [Plugin Tainacan](https://br.wordpress.org/plugins/tainacan/)
- PHP, HTML, CSS e JavaScript

## 🚀 Como reutilizar / rodar localmente

Para montar um acervo parecido do zero (caminho recomendado, em vez de ressuscitar a instalação antiga):

1. Instale um servidor local (XAMPP ou WAMP) com PHP e MySQL, ou use uma hospedagem com WordPress.
2. Instale o WordPress **atual** e ative o plugin Tainacan.
3. Crie suas coleções no Tainacan e importe os itens pela funcionalidade de importação do plugin.
4. Configuração do banco: copie `Pos-Tainacan/wp-config-sample.php` para `wp-config.php` **na sua instalação** e preencha com os dados do seu banco (nome, usuário, senha e as chaves/salts geradas em https://api.wordpress.org/secret-key/1.1/salt/). Veja também `Pos-Tainacan/wp-config.example.php` neste repositório. O `wp-config.php` com segredos reais nunca deve ser commitado — ele está no `.gitignore`.

O dump SQL original e o `wp-config.php` foram removidos do repositório em dezembro de 2026 por conterem credenciais e dados de usuários do WordPress; um dump limpo não foi incluído porque sanitizar um banco WordPress completo (usuários, metadados e opções serializadas) com segurança não é confiável. As imagens do acervo continuam em `Pos-Tainacan/wp-content/`. Para recriar o acervo, siga os passos acima com WordPress atual + Tainacan e reimporte os itens a partir das imagens.

## 📜 Licença

Distribuído sob a licença MIT. Consulte o arquivo `LICENSE` para mais informações.

## 🎯 Objetivo

Organizar e disponibilizar registros fotográficos de exposições para estudos acadêmicos e desenvolvimento de projetos relacionados à curadoria digital.
