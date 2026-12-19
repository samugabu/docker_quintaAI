<?php
$deportati = [
    [
        'slug' => 'mena',
        'nome' => 'Attilio Emilio Mena',
        'nascita' => '30 novembre 1911',
        'luogo_nascita' => 'Adro (BS)',
        'morte' => '22 maggio 1945',
        'luogo_morte' => 'Dachau (ospedale americano)',
        'causa' => 'TBC contratta in prigionia',
        'trasporto' => 'Convoglio 002',
        'categoria' => 'Militare',
        'lat' => 45.5416,
        'lng' => 10.2118,
        'profilo' => 'Di Alessandro Giovanni e Maria Tedeschi. Celibe, quarto di sette fratelli, possedeva la licenza elementare. Fu chiamato alle armi nel 1939 e incorporato nella 30ª sezione Sanità della Divisione di fanteria Lupi di Toscana.',
        'storia' => 'Nel settembre 1940 fu inviato in Albania, poi in Grecia nell’aprile 1941 e rientrò in Italia in ottobre. Nel novembre 1942 fu inviato nella Francia meridionale. Arrestato per un reato comune, fu condannato dal Tribunale militare di guerra della IV Armata e trasferito tra diversi carceri militari, tra cui Torino, Gaeta e la Fortezza di Peschiera del Garda. Il 20 settembre 1943 fu deportato a Dachau con il trasporto n. 2. Il 28 novembre fu trasferito nel sottocampo di München-Allach. Nel febbraio 1945 tornò al campo principale. Morì dopo la liberazione, nell’ospedale americano di Dachau.',
        'numero' => '54421',
        'campi' => 'Dachau · München-Allach',
        'tag' => 'Schutzhäftling · Arbeitszwang Reich',
        'fonte' => 'https://www.deportatibrescia.it/deportato-bresciano/mena-attilio-emilio/'
    ],
    [
        'slug' => 'ghidelli',
        'nome' => 'Oreste Ghidelli',
        'nascita' => '27 maggio 1913',
        'luogo_nascita' => 'Brescia',
        'morte' => '1 aprile 1945',
        'luogo_morte' => 'Zwickau (Flossenbürg)',
        'causa' => 'Non accertata; forse ucciso durante una marcia della morte',
        'trasporto' => 'Convoglio 118',
        'categoria' => 'Deportato politico',
        'lat' => 45.5380,
        'lng' => 10.2200,
        'profilo' => 'Di Giacomo e Maria Teresina Viglioli. Autista, prestò servizio nella Marina Militare dal 1933 al 1936. Dopo l’8 settembre 1943 avrebbe aiutato ad accompagnare in Svizzera ex militari alleati fuggiti dai campi di prigionia.',
        'storia' => 'Trasferitosi a Milano, fu arrestato e rinchiuso nel carcere di San Vittore, dove si trovava anche la fidanzata Angela. Il 18 gennaio 1945 fu trasferito nel campo di Bolzano-Gries e deportato a Flossenbürg il 23 gennaio, con il numero 43652. Il convoglio n. 118 era partito da Bolzano il 19 gennaio. Fu classificato come Schutzhäftling e Politisch; il mestiere dichiarato era meccanico. Il 21 febbraio 1945 fu trasferito nel sottocampo di Zwickau.',
        'numero' => '43652',
        'campi' => 'Flossenbürg · Zwickau',
        'tag' => 'Schutzhäftling · Politisch',
        'fonte' => 'https://www.deportatibrescia.it/deportato-bresciano/ghidelli-oreste/'
    ]
];

function info($v) {
    return htmlspecialchars((string)$v, ENT_QUOTES, 'UTF-8');
}

$immagini = [
    'mena' => [
        'pietra' => 'Attilio Emilio Mena Pietra.jpg',
        'frontale' => 'Attilio Emilio Mena frontale.jpg',
        'cielo' => 'Attilio Emilio cielo.jpg'
    ],
    'ghidelli' => [
        'pietra' => 'Oreste Ghidelli pietra.jpg',
        'frontale' => 'Oreste Ghidelli Frontale.jpg',
        'cielo' => 'Oreste Ghidelli Cielo.jpg'
    ]
];

function figura($classe, $slug, $tipo, $alt, $didascalia) {
    global $immagini;
    $file = $immagini[$slug][$tipo] ?? null;
    if ($file && is_file(__DIR__ . '/img/' . $file)) {
        $media = '<img src="img/' . rawurlencode($file) . '" alt="' . info($alt) . '" loading="lazy">';
    } else {
        $media = '<div style="min-height:180px;display:flex;align-items:center;justify-content:center;border:1px dashed #c00;color:#c00;font-size:.8rem;text-align:center;padding:1rem;">Immagine mancante:<br>' . info($file ?: $slug . ' ' . $tipo) . '</div>';
    }
    return '<figure class="shot ' . $classe . '">' . $media . '<figcaption>' . info($didascalia) . '</figcaption></figure>';
}

function galleria($d) {
    $slug = $d['slug'];
    $nome = $d['nome'];
    return '<div class="gallery">'
        . figura('shot-stone', $slug, 'pietra', 'Pietra d’inciampo dedicata a ' . $nome, 'Pietra d’inciampo')
        . figura('shot-front', $slug, 'frontale', 'Facciata dell’edificio dove abitava ' . $nome, 'L’abitazione')
        . figura('shot-sky', $slug, 'cielo', 'Veduta dal basso dell’edificio verso il cielo', 'Lo sguardo verso l’alto')
        . '</div>';
}

$template = file_get_contents(__DIR__ . '/../templates/index.tpl');

$punti = [];
foreach ($deportati as $d) {
    if (isset($d['lat'], $d['lng'])) {
        $punti[] = [
            'slug' => $d['slug'],
            'nome' => $d['nome'],
            'nascita' => $d['nascita'],
            'morte' => $d['morte'],
            'lat' => (float)$d['lat'],
            'lng' => (float)$d['lng']
        ];
    }
}

$cards = '';
foreach ($deportati as $d) {
    $cards .= '<article class="record" id="'.info($d['slug']).'">
      <div class="record-head">
          <div>
              <span class="eyebrow">Scheda biografica</span>
              <h2>'.info($d['nome']).'</h2>
          </div>
          <span class="mark">✦</span>
      </div>
      '.galleria($d).'
      <div class="facts">
        <div>
            <small>Nascita</small><strong>'.info($d['nascita']).'</strong>
            <span>'.info($d['luogo_nascita']).'</span>
        </div>
        <div>
            <small>Decesso</small><strong>'.info($d['morte']).'</strong>
            <span>'.info($d['luogo_morte']).'</span>
        </div>
        <div>
            <small>Trasporto</small><strong>'.info($d['trasporto']).'</strong>
            <span>Numero matricola: '.info($d['numero']).'</span>
        </div>
        <div>
            <small>Classificazione</small><strong>'.info($d['categoria']).'</strong>
            <span>'.info($d['tag']).'</span>
        </div>
      </div>
      <div class="story">
        <h3>Profilo</h3>
        <p>'.info($d['profilo']).'</p>
        <h3>La deportazione</h3>
        <p>'.info($d['storia']).'</p>
      </div>
      <div class="record-foot">
          <span><b>Luoghi:</b> '.info($d['campi']).'</span>
          <a href="'.info($d['fonte']).'" target="_blank" rel="noopener">Fonte ANED <span aria-hidden="true">↗</span></a>
      </div>
    </article>';
}
$template = str_replace('{{punti}}', info(json_encode($punti, JSON_UNESCAPED_UNICODE)), $template);
$template = str_replace('{{records}}', $cards, $template);
echo $template;