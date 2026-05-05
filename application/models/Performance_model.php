<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Performance_model extends CI_Model {

    public function __construct() {
        parent::__construct();
        $this->load->database();
    }

    // Reto: Calcular métricas totales de un jugador
    public function get_player_stats($player_id) {
        // TU CÓDIGO AQUÍ
        
        // REQUISITOS:
        // 1. Debes sumar (SUM) la columna 'goals' y llamarla 'total_goals'.
        // 2. Debes promediar (AVG) la columna 'rating' y llamarla 'avg_rating'.
        // 3. Debes filtrar solo para el $player_id solicitado.
        // 4. Retorna una sola fila (row) con esos resultados.
        
        // Pista: Investiga la función $this->db->select_sum() y $this->db->select_avg() en CI3.
        $this->db->select_sum("goals","total_goals");
        $this->db->select_avg("rating","avg_rating");
        $this->db->from("performances_logs");
        $this->db->where("player_id", $player_id);
        $query = $this->db->get();
        return $query->row();
    }
}