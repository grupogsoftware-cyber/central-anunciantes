<?php
class M_db extends Super_Model
{
    function get_posts($number = 10, $start = 0)
    {
        $this->db->select();
        $this->db->from('posts');
        $this->db->join('users','users.user_id = posts.user_id', 'left');
        $this->db->where('active',1);
        $this->db->order_by('date_added','desc');
        $this->db->limit($number, $start);
        $query = $this->db->get();
        return $query->result_array();
    }
    function get_post_count()
    {
        $this->db->select()->from('posts')->where('active',1);
        $query = $this->db->get();
        return $query->num_rows;
    }
    function get_post($post_id)
    {
        $this->db->select();
        $this->db->from('posts');
        $this->db->join('users','users.user_id = posts.user_id', 'left');
        $this->db->where(array('active'=>1,'post_id'=>$post_id));
        $this->db->order_by('date_added','desc');
        $query = $this->db->get();
        return $query->first_row('array');
    }
    
    function get_post_categoria($number = 10, $start = 0,$categoria)
    {
        $this->db->select();
        $this->db->from('posts');
        $this->db->join('users','users.user_id = posts.user_id', 'left');
        $this->db->where(array('active'=>1,'categoria'=>$categoria));
        $this->db->order_by('date_added','desc');
        $this->db->limit($number, $start);
        $query = $this->db->get();
        return $query->result_array();
    }
    function get_slug($slug)
    {
        $this->db->select();
        $this->db->from('posts');
        $this->db->join('users','users.user_id = posts.user_id', 'left');
        $this->db->where(array('active'=>1,'slug'=>$slug));
        $this->db->order_by('date_added','desc');
        $query = $this->db->get();
        return $query->first_row('array');
    }
    function insert_post($data)
    {
        $this->db->insert('posts',$data);
        return $this->db->insert_id();
    }
    
    function update_post($post_id, $data)
    {
        $this->db->where('post_id',$post_id);
        $this->db->update('posts',$data);
    }
    
    function delete_post($post_id)
    {
        $this->db->where('post_id',$post_id);
        $this->db->delete('posts');
    }

    /*CUSTOMER GENILSON*/
    public function ajax_get_imagens_blog($id_noticias) {
        $this->db->select('*');
        $this->db->from('imagem_blog');
        $this->db->where('noticia_id', $id_noticias);
        $this->db->order_by('data_criacao ASC');
        $query = $this->db->get();
        if ($query && ($query->num_rows > 0)) {
            return $query->result_array();
        }
        return false;
    }

    public function imagens_blog($id) {
        $this->db->select('*');
        $this->db->from('parceiro');
        $this->db->where('vitrine_id', $id);
        $this->db->order_by('data_criacao ASC');
        $query = $this->db->get();
        if ($query && ($query->num_rows > 0)) {
            return $query->result_array();
        }
        return false;
    }
    public function inserir_imagens_blog($noticia_id, $url) {
        $return = null;
        $result = $this->call('imagens_blog_inserir', array($noticia_id, $url), $return);
        if ($return == 'db_success_partner_insert') {
            return array('message' => $return, 'id' => $result[0]['noticia_id']);
        } else {
            return array('message' => $return, 'id' => null);
        }
    }

    public function remover_imagens_blog($imagem_id) {
        $return = null;
        $result = $this->call('imagens_blog_remover', array($imagem_id), $return);
        $localizacao = current($result);
        return array('return' => $return, 'localizacao' => $localizacao['localizacao']);
    }
}
