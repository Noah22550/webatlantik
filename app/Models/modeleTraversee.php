<?php
    namespace App\Models;
    use CodeIgniter\Model;

    class modeleTraversee extends Model
    {
        protected $table = 'traversee t';
        protected $primaryKey = 'NOTRAVERSEE'; // clé primaire
        protected $useAutoIncrement = true;
        protected $returnType = 'object'; // résultats retournés sous forme d'objet(s)
        protected $allowedFields = ['NOTRAVERSEE','NOLIAISON','NOBATEAU','DATEHEUREDEPART','DATEHEUREARRIVEE','CLOTUREEMBARQUEMENT'];
        public function getTraversee() {
            return $this->select('t.DATEHEUREDEPART, t.DATEHEUREDEPART, p.NOM as DEPART, po.NOM as ARRIVEE')
                    ->join('liaison l', 't.NOLIAISON = l.NOLIAISON')
                    ->join('port p', 'p.NOPORT = l.NOPORT_DEPART')
                    ->join('port po', 'po.NOPORT = l.NOPORT_ARRIVEE')
                    ->get()
                    ->getResult();
        }
    }
?>