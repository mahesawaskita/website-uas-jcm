module.exports = async function handler(req, res) {
  res.setHeader('Content-Type', 'application/json; charset=utf-8');

  if (req.method !== 'POST' && req.method !== 'GET') {
    return res.status(405).json({ error: 'Method not allowed' });
  }

  let text = '';
  let lang = 'id';

  if (req.method === 'GET') {
    text = String(req.query.text || '').trim();
    lang = String(req.query.lang || 'id').trim();
  } else {
    const body = typeof req.body === 'string' ? JSON.parse(req.body || '{}') : (req.body || {});
    text = String(body.text || '').trim();
    lang = String(body.lang || 'id').trim();
  }

  if (!text) {
    return res.status(400).json({ error: 'Silakan masukkan teks atau pilih salah satu Flashcard terlebih dahulu.' });
  }

  // Google Translate TTS works best under 200 chars per request
  const safeText = text.slice(0, 200);
  const ttsUrl = `https://translate.google.com/translate_tts?ie=UTF-8&q=${encodeURIComponent(safeText)}&tl=${encodeURIComponent(lang)}&client=tw-ob`;

  try {
    const response = await fetch(ttsUrl, {
      headers: {
        'User-Agent': 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36'
      }
    });

    if (!response.ok) {
      return res.status(502).json({
        error: `Gagal mengambil data suara dari server TTS (HTTP Status: ${response.status}).`,
        fallback: true
      });
    }

    const arrayBuffer = await response.arrayBuffer();
    const base64 = Buffer.from(arrayBuffer).toString('base64');

    return res.status(200).json({
      status: 'success',
      message: 'Audio berhasil disintesis oleh AI!',
      text: safeText,
      audio_base64: `data:audio/mp3;base64,${base64}`
    });
  } catch (err) {
    return res.status(502).json({
      error: 'Gagal terhubung ke layanan TTS eksternal.',
      fallback: true
    });
  }
};
