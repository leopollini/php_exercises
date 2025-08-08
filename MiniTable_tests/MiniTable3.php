<!-- Third version: content jsoned! -->

<?php
class MiniTable
{
    // fields: ["#field_name" : str, is_mandatory : bool]
    public $titles = [["tid", 1], ["name", 1], ["surname", 1], ["email", 0], ["bday", 0]];
    public $content = [];

    public $table = '';

    public function __construct($data_file = "MiniContent.json")
    {
        $this->data_file = $data_file;
        $this->fillTable();
        echo "<script>console.log('Minitable Created);</script>";
    }

    public function fillTable()
    {
        $file_content = file_get_contents(filename: $this->data_file) or die("Could not open file");
        $this->content = json_decode($file_content);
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
                    $this->table .= "<td>".$line->{$t[0]}."</td>";  // '{' and '}' are required because of object form of $line
                else
                    $this->table .= "<td></td>";
            $this->table .= "</tr>";
        }

        $this->table .= "</table>";
        echo $this->table;
    }
}
?>