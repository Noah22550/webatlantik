<?php
namespace App\Models;
use CodeIgniter\Model;

class modeleReserv extends Model
{
    protected $table            = 'reservation'; // ← sans alias
    protected $primaryKey       = 'NORESERVATION';
    protected $useAutoIncrement = true;
    protected $returnType       = 'object';
    protected $allowedFields    = ['NOTRAVERSEE', 'NOCLIENT', 'DATEHEURE', 'MONTANTTOTAL', 'PAYE', 'MODEREGLEMENT'];

    public function getTraverseeReservation()
    {
        return $this->select('reservation.NORESERVATION, reservation.DATEHEURE, reservation.MONTANTTOTAL, reservation.PAYE, t.DATEHEUREDEPART, pd.NOM as portdepart, pa.NOM as portarrivee')
            ->join('traversee t', 't.NOTRAVERSEE = reservation.NOTRAVERSEE', 'inner')
            ->join('liaison l', 'l.NOLIAISON = t.NOLIAISON', 'inner')
            ->join('port pd', 'pd.NOPORT = l.NOPORT_DEPART', 'inner')
            ->join('port pa', 'pa.NOPORT = l.NOPORT_ARRIVEE', 'inner')
            ->orderBy('reservation.DATEHEURE', 'DESC')
            ->findAll();
    }
    public function getreservationById($noreservation)
    {
      return $this->db->table('reservation r')
        ->select('r.NORESERVATION, 
                  r.DATEHEURE, 
                  r.MONTANTTOTAL, 
                  r.PAYE,
                  t.DATEHEUREDEPART,
                  pd.NOM as portdepart,
                  pa.NOM as portarrivee')
        ->join('traversee t', 't.NOTRAVERSEE = r.NOTRAVERSEE', 'inner')
        ->join('liaison l', 'l.NOLIAISON = t.NOLIAISON', 'inner')
        ->join('port pd', 'pd.NOPORT = l.NOPORT_DEPART', 'inner')
        ->join('port pa', 'pa.NOPORT = l.NOPORT_ARRIVEE', 'inner')
        ->where('r.NORESERVATION', $noreservation)
        ->get()
        ->getRowObject();
    }
   
}