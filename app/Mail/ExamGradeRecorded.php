<?php

namespace App\Mail;

use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Attachment;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;
use Illuminate\Queue\SerializesModels;

class ExamGradeRecorded extends Mailable
{
    use Queueable, SerializesModels;

    protected $student;
    protected $grade;
    protected $course;
    protected $email;
    /**
     * Create a new message instance.
     */
    public function __construct($student, $grade, $course, $email)
    {
        $this->student = $student;
        $this->grade = $grade;
        $this->course = $course;
        $this->email = $email;
    }

    /**
     * Get the message envelope.
     */
    public function envelope(): Envelope
    {
        return new Envelope(
            subject: 'Exam Grade Recorded',
        );
    }

    /**
     * Get the message content definition.
     */
    public function content(): Content
    {
        return new Content(
            markdown: 'mail.exam-grade-recorded',
            with: [
                'student' => $this->student,
                'email' => $this->email,
                'grade' => $this->grade,
                'course' => $this->course,
            ],
        );
    }

    /**
     * Get the attachments for the message.
     *
     * @return array<int, Attachment>
     */
    public function attachments(): array
    {
        return [];
    }
}
