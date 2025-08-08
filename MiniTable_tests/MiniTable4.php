
<?php
class MiniTable
{
    // Fourth vserion: content databased!
    // fields: ["#field_name" : str, is_mandatory : bool]
    public $titles = [["tid", 1], ["name", 1], ["surname", 1], ["email", 0], ["bday", 0]];
    public $content = [];
    public $table_name;
    public $database;
    public $table = '';
    public $table_id;

    public function __construct($table_name = "MiniTable", $table_id = "")
    {
        $this->table_name = $table_name;
        $this->table_id = $table_id;
        
        $this->database = new mysqli('localhost', 'leonardo', 'leonardo', 'TESTS') or die("Could not access DB");
        
        if ($this->database->connect_error) {
            die("Connection failed: " . $this->database->connect_error);
        }
        // echo "<script>console.log('Minitable Created. DB connected: ".$this->database->host_info."');</script>";
    }

    function modRow($data)
    {
        if (!isset($data->name) || !isset($data->surname) || empty($data->name) || empty($data->surname))
            return null;
    }
    
    function newRow($data)
    {
        if (isset($data->drop) && $data->drop == "true")
        {
            $this->database->query("DELETE FROM MiniTable");
            return null;
        }
        if (!isset($data->name) || !isset($data->surname) || empty($data->name) || empty($data->surname))
            return null;
            // $new_tid = (int)(mysqli_fetch_array($this->database->query("SELECT MAX(tid) FROM MiniTable"))["MAX(tid)"]) + 1;
        $this->database->query("INSERT INTO MiniTable ( name, surname, email, bday) VALUES ('$data->name', '$data->surname', '$data->email', '$data->bday')");
        $data->tid = $this->database->insert_id; // tid of last inserted row
        return (object)$data;
    }

    function __destruct()
    {
        $this->database->close();
    }
    
    public function fillTable()
    {
        $this->content = $this->database->query("SELECT * FROM ".$this->table_name)->fetch_all(MYSQLI_ASSOC);
    }

    public function printTable()
    {
        $this->fillTable();
        if (!empty($this->table_id))
            $this->table = "<table style='width:100%' id='".$this->table_id."'>";
        else
            $this->table = "<table style='width:100%'>";
        $this->table .= "<tr>";
        foreach ($this->titles as $t)
            $this->table .= "<th>".$t[0]."</th>";
        $this->table .= "</tr>";

        if ($this->content)
            foreach ($this->content as $line)
            {
                $this->table .= "<tr>";
                foreach ($this->titles as $t)
                {
                    if ($t[0] == "tid")
                        $this->table .= '<td class="field_tid" data-tid="'.$line[$t[0]].'">'.$line[$t[0]]."</td>";
                    else if (isset($line[$t[0]]))
                        $this->table .= "<td class='field_".$t[0]."'>".$line[$t[0]]."</td>";    // $line is in array form, no '{}'
                    else if (isset($line->{$t[0]}))
                        $this->table .= "<td class='field_".$t[0]."'>".$line->{$t[0]}."</td>";  // ... hopefully
                    else
                        $this->table .= "<td></td>";
                }
                $this->table .= "</tr>";
            }

        $this->table .= "</table>";
        echo $this->table;
    }
}
?>