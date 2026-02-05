<?php

namespace App\Mail;

use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Queue\SerializesModels;

class ReservaConfirmada extends Mailable
{
    use Queueable, SerializesModels;

    public $nome;
    public $data;
    public $hora;
    public $salao;
    public $codigo;

    public function __construct($nome, $data, $hora, $salao, $codigo)
    {
        $this->nome = $nome;
        $this->data = $data;
        $this->hora = $hora;
        $this->salao = $salao;
        $this->codigo = $codigo;
    }

    public function envelope(): \Illuminate\Mail\Mailables\Envelope
    {
        return new \Illuminate\Mail\Mailables\Envelope(
            subject: 'Reserva Confirmada'
        );
    }

    public function content(): \Illuminate\Mail\Mailables\Content
    {
        return new \Illuminate\Mail\Mailables\Content(
            view: 'email.reserva-confirmada',
            with: [
                'nome' => $this->nome,
                'data' => $this->data,
                'hora' => $this->hora,
                'salao' => $this->salao,
                'codigo' => $this->codigo,
            ]
        );
    }

    public function attachments(): array
    {
        return [];
    }
}
