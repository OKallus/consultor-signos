# 🪐 Consultor de Signos

Um projeto simples e intuitivo que identifica o signo do usuário com base na data de nascimento.

✨ Sobre o Projeto

O Consultor de Signos é uma aplicação em PHP que recebe a data de nascimento do usuário e determina automaticamente seu signo do zodíaco.
O sistema utiliza um arquivo XML contendo o intervalo de datas e a descrição de cada signo, realizando a comparação de forma precisa — incluindo os casos onde o signo atravessa a virada do ano.

O projeto possui uma interface construída com HTML + Bootstrap, oferecendo uma experiência limpa, moderna e responsiva.

🧠 Como Funciona
---
1. O usuário informa a data de nascimento em um formulário.
2. O backend em PHP converte essa data e compara com os intervalos definidos no arquivo signos.xml.
3. O sistema identifica o signo correspondente, trata exceções como faixas que cruzam anos diferentes e exibe:
    Nome do signo
    Descrição armazenada no XML.

Caso a data não esteja dentro de nenhuma faixa válida, o sistema retorna uma mensagem de erro amigável.

🧰 Tecnologias Utilizadas
---
1. PHP
2. HTML5
3. Bootstrap 5
4. XML (para armazenamento dos signos)

🎯 Objetivo
---
Demonstrar de forma simples como trabalhar com:

✔ Manipulação de datas no PHP

✔ Leitura de arquivos XML

✔ Estruturação de componentes reaproveitáveis

✔ Interface responsiva com Bootstrap
