========================================
              NEXUSMEDIA
        README DO PROJETO - v2
========================================

1. SOBRE O PROJETO
------------------
O NexusMedia é uma plataforma web para descoberta, organização e consumo
de conteúdos multimídia, com um ambiente de estudo no qual usuários
autenticados podem criar e organizar anotações relacionadas aos vídeos.

O projeto evoluiu da proposta inicial de gerenciamento de biblioteca de
vídeos para uma solução que também busca integrar o consumo de conteúdo
com apoio ao estudo.

Projeto desenvolvido como parte do Projeto Integrador do curso técnico
do Senac.


2. OBJETIVO
-----------
Desenvolver um sistema web para organização, descoberta e consumo de
conteúdos multimídia, oferecendo aos usuários autenticados um ambiente
integrado para criação e gerenciamento de anotações relacionadas aos
vídeos.


3. PRINCIPAIS FUNCIONALIDADES
-----------------------------
NÚCLEO:
- Cadastro de usuários
- Login e autenticação
- Área pública de conteúdos
- Cadastro e gerenciamento de vídeos
- Categorias
- Tipos de conteúdo
- Pesquisa e filtros
- Página de visualização/reprodução

DIFERENCIAL:
- Ambiente de estudo
- Anotações pessoais
- Anotações vinculadas aos vídeos
- Anotações vinculadas ao usuário
- Criar, editar e excluir anotações

EVOLUÇÕES:
- Vídeos externos incorporados, quando permitidos pela fonte
- Favoritos
- Playlists
- Histórico e progresso
- Informações específicas por tipo de conteúdo


4. VISÃO DO PRODUTO
-------------------
O NexusMedia busca unir duas necessidades:

1. Encontrar, organizar e consumir vídeos.
2. Registrar informações pessoais durante o estudo desses conteúdos.

O usuário poderá assistir a um vídeo e manter suas próprias anotações
associadas ao material.

Uma mesma mídia poderá ser utilizada por diferentes usuários, cada um
mantendo suas próprias anotações.


5. PERFIS DE ACESSO
-------------------
USUÁRIO:
- Criar conta
- Fazer login
- Consultar conteúdos
- Pesquisar e filtrar vídeos
- Assistir aos conteúdos disponíveis
- Criar e gerenciar suas próprias anotações

ADMINISTRADOR:
- Gerenciar usuários
- Gerenciar vídeos
- Gerenciar categorias
- Gerenciar tipos de conteúdo

A interface pública não deverá utilizar o menu administrativo como
navegação principal.


6. VÍDEOS
---------
A estrutura atual trabalha com vídeos cadastrados no banco.

A evolução poderá permitir diferentes fontes:

- LOCAL: arquivo disponível no ambiente da aplicação
- EXTERNO: conteúdo incorporado de uma fonte que permita esse recurso

A aplicação não terá como objetivo baixar vídeos de serviços externos.
A utilização de conteúdo externo deverá respeitar as condições e
permissões da respectiva fonte.


7. ANOTAÇÕES
------------
As anotações representam o principal diferencial da proposta.

Estrutura conceitual inicial:

- id_anotacao
- id_usuario
- id_video
- titulo
- conteudo
- data_criacao
- data_atualizacao

Relacionamentos:

USUARIO 1:N ANOTACAO
VIDEO   1:N ANOTACAO

O usuário autenticado será identificado pela sessão. O sistema não deverá
permitir que o usuário escolha manualmente o id_usuario da anotação.


8. ARQUITETURA
--------------
O projeto utiliza:

- MVC (Model-View-Controller)
- DAO (Data Access Object)

Fluxo:

VIEW
  |
  v
CONTROLLER
  |
  v
DAO
  |
  v
MYSQL / MARIADB

Os Models representam as entidades utilizadas pelos módulos.


9. TECNOLOGIAS
--------------
- PHP
- HTML
- CSS
- JavaScript
- MySQL / MariaDB
- XAMPP
- Visual Studio Code
- Git
- GitHub


10. ESTRUTURA ATUAL
-------------------
nexusmedia/
|
+-- assets/
|   +-- css/
|   +-- js/
|
+-- config/
|   +-- Database.php
|
+-- controller/
|
+-- dao/
|
+-- model/
|
+-- view/
|   +-- categoria/
|   +-- tipo_conteudo/
|   +-- usuario/
|   +-- video/
|   +-- template/
|
+-- index.php


11. CONFIGURAÇÃO LOCAL
----------------------
Ambiente:
- XAMPP
- Apache
- MySQL/MariaDB

Host: localhost
Usuário: root
Senha: vazia
Banco: nexusmedia

Arquivo de conexão:
config/Database.php

Diretório:
C:\xampp\htdocs\nexusmedia

Acesso:
http://localhost/nexusmedia/


12. ESTADO ATUAL
----------------
[OK] Nome NexusMedia
[OK] Banco nexusmedia
[OK] Estrutura MVC + DAO
[OK] CRUD de categorias
[OK] CRUD de tipos de conteúdo
[OK] CRUD de usuários
[OK] CRUD de vídeos
[OK] Seleção de categoria/tipo/usuário no cadastro de vídeos
[OK] Header e footer iniciais
[OK] CSS visual inicial

[PRÓXIMO] Cadastro e login
[PRÓXIMO] Sessão e autenticação
[PRÓXIMO] Separação entre área pública e administrativa
[PRÓXIMO] Página pública de vídeos
[PRÓXIMO] Reprodução
[PRÓXIMO] Ambiente de anotações


13. ROADMAP
-----------
FASE 1 - FUNDAÇÃO
- Banco de dados
- MVC + DAO
- CRUDs básicos

FASE 2 - AUTENTICAÇÃO
- Cadastro
- Login
- Sessão
- Controle de acesso

FASE 3 - ÁREA PÚBLICA
- Home
- Catálogo
- Categorias
- Pesquisa
- Filtros

FASE 4 - CONTEÚDO
- Página do vídeo
- Player
- Vídeos locais
- Avaliação técnica de fontes externas

FASE 5 - DIFERENCIAL
- Ambiente de estudo
- Criar anotação
- Editar anotação
- Excluir anotação
- Vincular anotação ao usuário e ao vídeo

FASE 6 - EVOLUÇÕES
- Favoritos
- Playlists
- Histórico
- Progresso
- Informações específicas de mídia

FASE 7 - FINALIZAÇÃO
- Testes completos
- Segurança
- Responsividade
- Melhorias de interface
- Documentação final
- Apresentação


14. ESCOPO FORA DA VERSÃO ATUAL
-------------------------------
O mapa mental não faz parte do escopo atual.

Ele poderá ser avaliado como evolução futura, caso haja tempo e necessidade.


15. CONTROLE DE VERSÃO
----------------------
O projeto utiliza Git e GitHub.

O histórico existente deverá ser preservado. As mudanças da nova proposta
devem ser registradas em commits separados e descritivos.


16. OBSERVAÇÃO SOBRE O DESENVOLVIMENTO
---------------------------------------
O NexusMedia ainda está em desenvolvimento.

A prioridade é construir e testar as funcionalidades principais antes
do refinamento visual final.

Novos recursos deverão ser incorporados de forma incremental, evitando
alterações antecipadas no banco de dados ou na arquitetura sem requisito
definido.


========================================
              NEXUSMEDIA
========================================
