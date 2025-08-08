<!-- Second version: content objectified! -->

<?php
class MiniTable
{
    // fields: ["#field_name" : str, is_mandatory : bool]
    public $titles = [["tid", 1], ["name", 1], ["surname", 1], ["email", 0], ["bday", 0]];
    public $content = [];

    public $table = '';

    public function __construct()
    {
        $this->fillTable();
        echo "<script>console.log('Minitable Created');</script>";
    }

    public function fillTable()
    {
        $this->content = 
        [
            (object)['tid' => 1, "name" => 'leo', "surname" => 'polni', "email" => 'haha@gmail.com', "bday" => '0/0/123'],
            (object)['tid' => 2, "name" => 'lao', "surname" => 'pofti', "email" => 'lel.com'],
            (object)['tid' => 3, "name" => 'lio', "surname" => 'erei'],
            (object)['tid' => 4, "name" => 'carlo', "surname" => 'mierr', "bday" => '323/12354/0']
        ];
    }

    public function printTable()
    {
        $this->table = "<table style='width:100%'>";
        $this->table .= "<tr>";
        foreach ($this->titles as $t)
            $this->table .= "<th>".$t[0]."</th>";
        $this->table .= "</tr>";

        foreach ($this->content as $line)
        {
            $this->table .= "<tr>";
            foreach ($this->titles as $t)
                if (isset($line->{$t[0]}))
                    $this->table .= "<td>".$line->{$t[0]}."</td>";
                else
                    $this->table .= "<td></td>";
            $this->table .= "</tr>";
        }

        $this->table .= "</table>";
        echo $this->table;
    }
}
?>