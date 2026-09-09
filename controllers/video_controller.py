from dao.video_dao import VideoDAO


class VideoController:

    def __init__(self):

        self.dao = VideoDAO()

    def listar_videos(self):

        return self.dao.listar_videos()

    def pesquisar_videos(self, texto):

        return self.dao.pesquisar_videos(texto)

    def listar_por_categoria(self, id_categoria):

        return self.dao.listar_por_categoria(id_categoria)