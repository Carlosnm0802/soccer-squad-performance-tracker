<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Match_model extends CI_Model {

    public function __construct() {
        parent::__construct();
        $this->load->database();
    }

    // Reto A: Traer todos los partidos (Ordenados por fecha descendente)
    public function get_all_matches() {
        // TU CÓDIGO AQUÍ
        // Pista 1: Investiga la función $this->db->order_by() en CodeIgniter 3.
        // Pista 2: Usa $this->db->get() para retornar el arreglo de objetos.
        $this->db->select("*");
        $this->db->from("matches");
        $this->db->order_by("match_date", "DESC");
        $query = $this->db->get();
        return $query->result();
    }

    // Reto B: Insertar un nuevo partido
    public function insert_match($data) {
        // TU CÓDIGO AQUÍ
        // La variable $data será un arreglo asociativo con los datos del formulario.
        // Pista: Investiga la función $this->db->insert()
        // DEBES RETORNAR algo que me indique si la inserción fue exitosa o el ID del nuevo registro.
        if( $this->db->insert("matches", $data)) {
            return $this->db->insert_id();
        }
        return false;
        }
}