<!-- Zero version: plain and simple manually-inserted data. -->

<?php
class MiniTable
{
    // fields: ["#field_name" : str, is_mandatory : bool]
    public $titles = [["tid", 1], ["name", 1], ["surname", 1], ["email", 0], ["bday", 0]];
    public $content = [];

    public function __construct()
    {
        $this->fillTable();
        echo "<script>console.log('Minitable Created');</script>";
    }

    public function fillTable()
    {
        $this->content = 
        [
            [1, 'leo', 'polni', 'haha@gmail.com', '0/0/123'],
            [2, 'lao', 'pofti', 'lel.com', null],
            [3, 'lio', 'erei', null, null],
            [4, 'carlo', 'mierr', null, '323/12354/0'],
        ];
    }

    public function printTable()
    {
        echo "<table style='width:100%'>";
        echo "<tr>";
        foreach ($this->titles as $t)
            echo "<th>".$t[0]."</th>";
        echo "</tr>";

        foreach ($this->content as $line)
        {
            echo "<tr>";
            foreach ($line as $field)
                echo "<td>".$field."</td>";
            echo "</tr>";
        }

        echo "</table>";
    }
}
?>