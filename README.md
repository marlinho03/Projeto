========================================
            VIDEOVAULT
       README DO PROJETO
========================================

1. SOBRE O PROJETO
------------------
O VideoVault é um aplicativo desktop desenvolvido para gerenciar uma
biblioteca de vídeos.

A proposta é permitir que o usuário organize vídeos em categorias e
playlists, pesquise conteúdos e utilize controles básicos de reprodução.

O projeto foi desenvolvido como parte do Projeto Integrador do curso
técnico do Senac.


2. OBJETIVO
-----------
Criar uma aplicação que centralize o gerenciamento de uma biblioteca
de vídeos, facilitando a organização, localização e reprodução.


3. PRINCIPAIS FUNCIONALIDADES
-----------------------------
- Visualização da biblioteca de vídeos
- Pesquisa de vídeos pelo nome
- Organização por categorias
- Criação de playlists
- Associação de vídeos às playlists
- Interface gráfica
- Controles básicos de reprodução
- Armazenamento das informações em banco de dados


4. TECNOLOGIAS UTILIZADAS
-------------------------
- Python
- Tkinter
- MySQL / MariaDB
- XAMPP
- mysql-connector-python
- Visual Studio Code

Arquitetura:
- MVC (Model-View-Controller)
- DAO (Data Access Object)


5. ESTRUTURA DO PROJETO
-----------------------
videovault/
|
+-- main.py
|
+-- config/
|   +-- database.py
|
+-- models/
|   +-- video.py
|
+-- dao/
|   +-- video_dao.py
|
+-- controllers/
|   +-- video_controller.py
|
+-- views/
    +-- main_view.py


6. RESPONSABILIDADE DAS CAMADAS
-------------------------------
MODEL
Representa os dados utilizados pelo sistema.

VIEW
Responsável pela interface gráfica utilizando Tkinter.

CONTROLLER
Coordena as ações do usuário e a comunicação entre interface e dados.

DAO
Responsável pelo acesso ao banco de dados e pelas consultas SQL.

CONFIG
Contém a configuração de conexão com o banco de dados.

MAIN
Ponto de entrada da aplicação.


7. BANCO DE DADOS
-----------------
Nome do banco:
videovault

Tabelas:
- categoria
- video
- playlist
- playlist_video

Relacionamentos:
- Um vídeo pode pertencer a uma categoria.
- Uma playlist pode possuir vários vídeos.
- Um vídeo pode estar em várias playlists.
- playlist_video faz o relacionamento entre playlists e vídeos.


8. CATEGORIAS CADASTRADAS
-------------------------
1 - Gameplay
2 - Filmes
3 - Séries
4 - Tutoriais
5 - Outros


9. REQUISITOS
-------------
- Python instalado
- XAMPP instalado
- MySQL/MariaDB funcionando
- Banco de dados "videovault" criado
- mysql-connector-python instalado


10. INSTALAÇÃO DA BIBLIOTECA
----------------------------
No terminal do VS Code:

python -m pip install mysql-connector-python


11. COMO EXECUTAR
-----------------
1. Abra o XAMPP.
2. Inicie o MySQL.
3. Abra a pasta do projeto no VS Code.
4. Abra o terminal.
5. Execute:

python main.py

A interface do VideoVault será aberta.


12. CONFIGURAÇÃO DO BANCO
-------------------------
Host: localhost
Usuário: root
Senha: vazia
Banco: videovault

Essas configurações estão em:

config/database.py


13. OBSERVAÇÃO SOBRE A REPRODUÇÃO
----------------------------------
A versão atual possui a interface e os controles básicos do player
como protótipo.

Os vídeos cadastrados no banco são dados de teste. A reprodução real
de arquivos de vídeo poderá ser integrada posteriormente utilizando
um backend apropriado para decodificação e reprodução.


14. ESTADO ATUAL DO PROJETO
---------------------------
[OK] Banco de dados criado
[OK] Tabelas e relacionamentos
[OK] Dados de teste
[OK] Interface gráfica
[OK] Pesquisa de vídeos
[OK] Integração Python + MySQL
[OK] Estrutura MVC + DAO
[OK] Categorias
[OK] Playlists no banco de dados

Possíveis evoluções:
- Carregamento dinâmico das categorias
- Gerenciamento de playlists pela interface
- Cadastro e remoção de vídeos
- Reprodução real de vídeos
- Histórico de reprodução
- Sistema de favoritos
- Melhorias na interface


15. AUTOR
---------
Projeto desenvolvido para fins acadêmicos como parte do Projeto
Integrador do curso técnico do Senac.

========================================
              VideoVault
========================================
