<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Template;

class TemplateSeeder extends Seeder
{
    public function run(): void
    {
        $templates = [
            [
                'nama_template' => 'Template Rapat',
                'jenis' => 'rapat',
                'deskripsi' => 'Template undangan untuk rapat koordinasi atau evaluasi',
                'konten_template' => '
                    <div style="font-family: Arial, sans-serif; max-width: 600px; margin: 0 auto; padding: 20px;">
                        <h2 style="color: #0A2342; text-align: center;">UNDANGAN RAPAT</h2>
                        <hr style="border: 2px solid #FFF8E1;">
                        
                        <p>Kepada Yth.<br><strong>{nama_dosen}</strong></p>
                        
                        <p>Dengan hormat,</p>
                        
                        <p>Dalam rangka {deskripsi_acara}, kami mengundang Bapak/Ibu untuk menghadiri:</p>
                        
                        <table style="width: 100%; margin: 20px 0;">
                            <tr>
                                <td style="padding: 5px;"><strong>Acara</strong></td>
                                <td style="padding: 5px;">: {judul_acara}</td>
                            </tr>
                            <tr>
                                <td style="padding: 5px;"><strong>Hari/Tanggal</strong></td>
                                <td style="padding: 5px;">: {tanggal_acara}</td>
                            </tr>
                            <tr>
                                <td style="padding: 5px;"><strong>Waktu</strong></td>
                                <td style="padding: 5px;">: {waktu_mulai} - {waktu_selesai} WIB</td>
                            </tr>
                            <tr>
                                <td style="padding: 5px;"><strong>Tempat</strong></td>
                                <td style="padding: 5px;">: {tempat}</td>
                            </tr>
                        </table>
                        
                        <p><strong>Agenda:</strong></p>
                        <p>{agenda}</p>
                        
                        <p>Demikian undangan ini kami sampaikan. Atas perhatian dan kehadiran Bapak/Ibu, kami ucapkan terima kasih.</p>
                        
                        <div style="margin-top: 40px;">
                            <p>Hormat kami,</p>
                            <p><strong>{pengirim}</strong><br>NIM: {nim}</p>
                        </div>
                    </div>
                ',
                'is_active' => true,
            ],
            [
                'nama_template' => 'Template Seminar',
                'jenis' => 'seminar',
                'deskripsi' => 'Template undangan untuk seminar atau workshop',
                'konten_template' => '
                    <div style="font-family: Arial, sans-serif; max-width: 600px; margin: 0 auto; padding: 20px;">
                        <h2 style="color: #0A2342; text-align: center;">UNDANGAN SEMINAR</h2>
                        <hr style="border: 2px solid #FFF8E1;">
                        
                        <p>Kepada Yth.<br><strong>{nama_dosen}</strong></p>
                        
                        <p>Dengan hormat,</p>
                        
                        <p>Dengan ini kami mengundang Bapak/Ibu untuk hadir dalam acara:</p>
                        
                        <div style="background: #f5f5f5; padding: 20px; border-radius: 10px; margin: 20px 0;">
                            <h3 style="color: #0A2342; margin-top: 0;">{judul_acara}</h3>
                            <p>{deskripsi_acara}</p>
                        </div>
                        
                        <table style="width: 100%; margin: 20px 0;">
                            <tr>
                                <td style="padding: 5px;"><strong>Hari/Tanggal</strong></td>
                                <td style="padding: 5px;">: {tanggal_acara}</td>
                            </tr>
                            <tr>
                                <td style="padding: 5px;"><strong>Waktu</strong></td>
                                <td style="padding: 5px;">: {waktu_mulai} - {waktu_selesai} WIB</td>
                            </tr>
                            <tr>
                                <td style="padding: 5px;"><strong>Tempat</strong></td>
                                <td style="padding: 5px;">: {tempat}</td>
                            </tr>
                        </table>
                        
                        <p><strong>Susunan Acara:</strong></p>
                        <p>{agenda}</p>
                        
                        <p>Kehadiran Bapak/Ibu sangat kami harapkan. Atas perhatian dan partisipasinya, kami ucapkan terima kasih.</p>
                        
                        <div style="margin-top: 40px;">
                            <p>Hormat kami,</p>
                            <p><strong>Panitia Pelaksana</strong><br>{pengirim}<br>NIM: {nim}</p>
                        </div>
                    </div>
                ',
                'is_active' => true,
            ],
            [
                'nama_template' => 'Template Sidang',
                'jenis' => 'sidang',
                'deskripsi' => 'Template undangan untuk sidang skripsi/tesis',
                'konten_template' => '
                    <div style="font-family: Arial, sans-serif; max-width: 600px; margin: 0 auto; padding: 20px;">
                        <h2 style="color: #0A2342; text-align: center;">UNDANGAN SIDANG</h2>
                        <hr style="border: 2px solid #FFF8E1;">
                        
                        <p>Kepada Yth.<br><strong>{nama_dosen}</strong></p>
                        
                        <p>Dengan hormat,</p>
                        
                        <p>Yang bertanda tangan di bawah ini:</p>
                        
                        <table style="width: 100%; margin: 20px 0;">
                            <tr>
                                <td style="padding: 5px;">Nama</td>
                                <td style="padding: 5px;">: {pengirim}</td>
                            </tr>
                            <tr>
                                <td style="padding: 5px;">NIM</td>
                                <td style="padding: 5px;">: {nim}</td>
                            </tr>
                        </table>
                        
                        <p>Dengan ini mengundang Bapak/Ibu untuk menjadi penguji/pembimbing dalam:</p>
                        
                        <div style="background: #f5f5f5; padding: 20px; border-radius: 10px; margin: 20px 0;">
                            <h3 style="color: #0A2342; margin-top: 0;">{judul_acara}</h3>
                        </div>
                        
                        <table style="width: 100%; margin: 20px 0;">
                            <tr>
                                <td style="padding: 5px;"><strong>Hari/Tanggal</strong></td>
                                <td style="padding: 5px;">: {tanggal_acara}</td>
                            </tr>
                            <tr>
                                <td style="padding: 5px;"><strong>Waktu</strong></td>
                                <td style="padding: 5px;">: {waktu_mulai} - {waktu_selesai} WIB</td>
                            </tr>
                            <tr>
                                <td style="padding: 5px;"><strong>Tempat</strong></td>
                                <td style="padding: 5px;">: {tempat}</td>
                            </tr>
                        </table>
                        
                        <p>Demikian undangan ini kami sampaikan. Atas perhatian dan kesediaan Bapak/Ibu, kami ucapkan terima kasih.</p>
                        
                        <div style="margin-top: 40px;">
                            <p>Hormat saya,</p>
                            <p><strong>{pengirim}</strong><br>NIM: {nim}</p>
                        </div>
                    </div>
                ',
                'is_active' => true,
            ],
        ];

        foreach ($templates as $template) {
            Template::create($template);
        }
    }
}