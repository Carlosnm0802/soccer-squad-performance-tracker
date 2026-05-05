<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Player_model extends CI_Model {

    public function __construct() {
        parent::__construct();
        $this->load->database();
    }

    // Reto A: Traer todos los jugadores
    public function get_all_players() {
        // TU CÓDIGO AQUÍ
        // Pista: Usa el Query Builder de CI3 para obtener la tabla 'players'
        // Debe retornar un arreglo de objetos (result)
        $this->db->select('*');
        $this->db->from("players");
        $query = $this->db->get();
        return $query->result();
    }

    // Reto B: Traer un jugador por su ID
    public function get_player_by_id($id) {
        // TU CÓDIGO AQUÍ
        // Pista: Usa una condición (where) antes de hacer el get.
        // Debe retornar una sola fila (row)
        $this->db->select('*');
        $this->db->from("players");
        $this->db->where('id', $id);
        $query = $this->db->get();
        return $query->row();
    }
}