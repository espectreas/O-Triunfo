<?php

class Rei {
    private string $tipo;
    private string $link;

    public function __construct($tipo, $link) {
        $this->tipo = $tipo;
        $this->link = $link;
    }

    public function __toString()
    {
        return ("<a href='http://localhost/TriunfoReis/triunfo.php?tipo=" . $this->tipo . "'><img src='" . $this->link . "' width='200px' title='" . $this->tipo . "'></a>");
    }

    /**
     * Get the value of tipo
     */
    public function getTipo(): string
    {
        return $this->tipo;
    }

    /**
     * Set the value of tipo
     */
    public function setTipo(string $tipo): self
    {
        $this->tipo = $tipo;

        return $this;
    }

    /**
     * Get the value of link
     */
    public function getLink(): string
    {
        return $this->link;
    }

    /**
     * Set the value of link
     */
    public function setLink(string $link): self
    {
        $this->link = $link;

        return $this;
    }
}