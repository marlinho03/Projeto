from config.database import Database
from models.video import Video


class VideoDAO:

    def listar_videos(self):

        conn = Database.conectar()
        cursor = conn.cursor(dictionary=True)

        sql = """
            SELECT
                v.id_video,
                v.titulo,
                v.duracao,
                c.nome AS categoria

            FROM video v

            LEFT JOIN categoria c
                ON v.id_categoria = c.id_categoria

            ORDER BY v.titulo
        """

        cursor.execute(sql)

        registros = cursor.fetchall()

        cursor.close()
        conn.close()

        videos = []

        for registro in registros:

            video = Video(
                id_video=registro["id_video"],
                titulo=registro["titulo"],
                duracao=registro["duracao"],
                categoria=registro["categoria"]
            )

            videos.append(video)

        return videos

    # ---------------------------------------------------------

    def pesquisar_videos(self, texto):

        conn = Database.conectar()
        cursor = conn.cursor(dictionary=True)

        sql = """
            SELECT
                v.id_video,
                v.titulo,
                v.duracao,
                c.nome AS categoria

            FROM video v

            LEFT JOIN categoria c
                ON v.id_categoria = c.id_categoria

            WHERE v.titulo LIKE %s

            ORDER BY v.titulo
        """

        cursor.execute(
            sql,
            ("%" + texto + "%",)
        )

        registros = cursor.fetchall()

        cursor.close()
        conn.close()

        videos = []

        for registro in registros:

            video = Video(
                id_video=registro["id_video"],
                titulo=registro["titulo"],
                duracao=registro["duracao"],
                categoria=registro["categoria"]
            )

            videos.append(video)

        return videos

    # ---------------------------------------------------------

    def listar_por_categoria(self, id_categoria):

        conn = Database.conectar()
        cursor = conn.cursor(dictionary=True)

        sql = """
            SELECT
                v.id_video,
                v.titulo,
                v.duracao,
                c.nome AS categoria

            FROM video v

            INNER JOIN categoria c
                ON v.id_categoria = c.id_categoria

            WHERE c.id_categoria = %s

            ORDER BY v.titulo
        """

        cursor.execute(
            sql,
            (id_categoria,)
        )

        registros = cursor.fetchall()

        cursor.close()
        conn.close()

        videos = []

        for registro in registros:

            video = Video(
                id_video=registro["id_video"],
                titulo=registro["titulo"],
                duracao=registro["duracao"],
                categoria=registro["categoria"]
            )

            videos.append(video)

        return videos