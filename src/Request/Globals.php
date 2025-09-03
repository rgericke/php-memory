<?php

namespace Request;

class Globals
{
    private Session $session;

    private Query $query;

    public function __construct()
    {
        $this->session = new Session();
        $this->query = new Query();
    }

    public function getSession(): Session
    {
        return $this->session;
    }

    public function getQuery(): Query
    {
        return $this->query;
    }
}