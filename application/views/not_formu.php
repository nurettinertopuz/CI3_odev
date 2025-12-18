<!DOCTYPE html>
<html lang="tr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Öğrenci Not Hesaplama - Index Sayfası</title>
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }
        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            min-height: 100vh;
            padding: 20px;
        }
        .container {
            max-width: 900px;
            margin: 0 auto;
        }
        h1 {
            text-align: center;
            color: #fff;
            margin-bottom: 30px;
            text-shadow: 2px 2px 4px rgba(0,0,0,0.3);
        }
        .form-container {
            background: #fff;
            padding: 30px;
            border-radius: 15px;
            box-shadow: 0 10px 30px rgba(0,0,0,0.2);
            margin-bottom: 30px;
        }
        .form-group {
            margin-bottom: 20px;
        }
        label {
            display: block;
            margin-bottom: 8px;
            font-weight: 600;
            color: #333;
        }
        input[type="text"],
        input[type="number"],
        select {
            width: 100%;
            padding: 12px 15px;
            border: 2px solid #e0e0e0;
            border-radius: 8px;
            font-size: 16px;
            transition: border-color 0.3s;
        }
        input:focus,
        select:focus {
            outline: none;
            border-color: #667eea;
        }
        .btn {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: #fff;
            padding: 12px 30px;
            border: none;
            border-radius: 8px;
            font-size: 16px;
            cursor: pointer;
            transition: transform 0.2s, box-shadow 0.2s;
            text-decoration: none;
            display: inline-block;
        }
        .btn:hover {
            transform: translateY(-2px);
            box-shadow: 0 5px 15px rgba(102, 126, 234, 0.4);
        }
        .btn-danger {
            background: linear-gradient(135deg, #ff6b6b 0%, #ee5a5a 100%);
        }
        .error {
            color: #e74c3c;
            font-size: 14px;
            margin-top: 5px;
        }
        table {
            width: 100%;
            border-collapse: collapse;
            background: #fff;
            border-radius: 15px;
            overflow: hidden;
            box-shadow: 0 10px 30px rgba(0,0,0,0.2);
        }
        th, td {
            padding: 15px;
            text-align: left;
        }
        th {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: #fff;
            font-weight: 600;
        }
        tr:nth-child(even) {
            background: #f8f9fa;
        }
        tr:hover {
            background: #e9ecef;
        }
        .gecme {
            font-weight: bold;
            padding: 5px 10px;
            border-radius: 5px;
        }
        .gecti {
            background: #d4edda;
            color: #155724;
        }
        .kaldi {
            background: #f8d7da;
            color: #721c24;
        }
        .formula {
            color: #667eea;
            font-weight: bold;
            font-style: italic;
        }
    </style>
</head>
<body>
    <div class="container">
        <h1>Index Sayfası</h1>
        
        <div class="form-container">
            <h2 style="margin-bottom: 20px; color: #333;"></h2>
            
            <?php echo form_open('ogrenci_not/kaydet'); ?>
            
            <div class="form-group">
                <label for="ogrenci_adi">Öğrenci Adı:</label>
                <input type="text" name="ogrenci_adi" id="ogrenci_adi" 
                       value="<?php echo set_value('ogrenci_adi'); ?>" 
                       placeholder="Öğrenci adını giriniz">
                <?php echo form_error('ogrenci_adi', '<div class="error">', '</div>'); ?>
            </div>
            
            <div class="form-group">
                <label for="ders_adi">Ders Seçiniz:</label>
                <select name="ders_adi" id="ders_adi">
                    <option value="">-- Ders Seçin --</option>
                    <option value="Matematik" <?php echo set_select('ders_adi', 'Matematik'); ?>>Matematik</option>
                    <option value="Fizik" <?php echo set_select('ders_adi', 'Fizik'); ?>>Fizik</option>
                    <option value="Kimya" <?php echo set_select('ders_adi', 'Kimya'); ?>>Kimya</option>
                    <option value="Biyoloji" <?php echo set_select('ders_adi', 'Biyoloji'); ?>>Biyoloji</option>
                    <option value="Türkçe" <?php echo set_select('ders_adi', 'Türkçe'); ?>>Türkçe</option>
                    <option value="İngilizce" <?php echo set_select('ders_adi', 'İngilizce'); ?>>İngilizce</option>
                </select>
                <?php echo form_error('ders_adi', '<div class="error">', '</div>'); ?>
            </div>
            
            <div class="form-group">
                <label for="vize">Vize (%40):</label>
                <input type="number" name="vize" id="vize" min="0" max="100" step="0.01"
                       value="<?php echo set_value('vize'); ?>" 
                       placeholder="Vize notunu giriniz (0-100)">
                <?php echo form_error('vize', '<div class="error">', '</div>'); ?>
            </div>
            
            <div class="form-group">
                <label for="final">Final (%60):</label>
                <input type="number" name="final" id="final" min="0" max="100" step="0.01"
                       value="<?php echo set_value('final'); ?>" 
                       placeholder="Final notunu giriniz (0-100)">
                <?php echo form_error('final', '<div class="error">', '</div>'); ?>
            </div>
            
            <div class="form-group">
                <label>Hesaplanan Geçme Notu:</label>
                <?php
                $vize_val = set_value('vize');
                $final_val = set_value('final');
                if($vize_val !== '' && $final_val !== '') {
                    $hesaplanan = ($vize_val * 0.40) + ($final_val * 0.60);
                    echo '<p class="formula">' . number_format($hesaplanan, 2) . '</p>';
                } else {
                    echo '<p class="formula">-</p>';
                }
                ?>
            </div>
            
            <button type="submit" class="btn">Kaydet</button>
            
            <?php echo form_close(); ?>
        </div>
        
        <?php if (!empty($notlar)): ?>
        <h2 style="color: #fff; margin-bottom: 15px;">Kayıtlı Notlar</h2>
        <table>
            <thead>
                <tr>
                    <th>id</th>
                    <th>ogrenci_adi</th>
                    <th>ders_adi</th>
                    <th>vize</th>
                    <th>final</th>
                    <th>hesaplanan_gecme_notu</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($notlar as $not): ?>
                <tr>
                    <td><?php echo $not->id; ?></td>
                    <td><?php echo $not->ogrenci_adi; ?></td>
                    <td><?php echo $not->ders_adi; ?></td>
                    <td><?php echo $not->vize; ?></td>
                    <td><?php echo $not->final; ?></td>
                    <td>
                        <span class="gecme <?php echo ($not->gecme_notu >= 50) ? 'gecti' : 'kaldi'; ?>">
                            <?php echo number_format($not->gecme_notu, 2); ?>
                        </span>
                    </td>
                </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
        <?php endif; ?>
    </div>
</body>
</html>
