const dns = require('dns').promises;
const net = require('net');

function measureTcpLatency(host, port, timeoutMs = 2500) {
  return new Promise((resolve) => {
    const start = Date.now();
    const socket = new net.Socket();
    let settled = false;

    const finish = (ms) => {
      if (settled) return;
      settled = true;
      socket.destroy();
      resolve(ms);
    };

    socket.setTimeout(timeoutMs);
    socket.once('connect', () => finish(Date.now() - start));
    socket.once('timeout', () => finish(-1));
    socket.once('error', () => finish(-1));

    try {
      socket.connect(port, host);
    } catch {
      finish(-1);
    }
  });
}

module.exports = async function handler(req, res) {
  res.setHeader('Content-Type', 'application/json; charset=utf-8');

  if (req.method !== 'POST' && req.method !== 'GET') {
    return res.status(405).json({ error: 'Method not allowed' });
  }

  let rawUrl = '';
  if (req.method === 'GET') {
    rawUrl = String(req.query.url || '').trim();
  } else {
    const body = typeof req.body === 'string' ? JSON.parse(req.body || '{}') : (req.body || {});
    rawUrl = String(body.url || '').trim();
  }

  if (!rawUrl) {
    return res.status(400).json({ error: 'Silakan masukkan URL atau domain target.' });
  }

  let targetUrl = rawUrl;
  if (!/^https?:\/\//i.test(targetUrl)) {
    targetUrl = 'https://' + targetUrl;
  }

  let parsed;
  try {
    parsed = new URL(targetUrl);
  } catch {
    return res.status(400).json({ error: 'Domain tidak valid. Silakan masukkan URL yang benar.' });
  }

  const domain = parsed.hostname;
  if (!domain || !domain.includes('.')) {
    return res.status(400).json({ error: 'Domain tidak valid. Contoh: github.com atau google.com' });
  }

  // 1. DNS Lookup
  let ip = 'Tidak ditemukan';
  try {
    const lookup = await dns.lookup(domain);
    ip = lookup.address;
  } catch {
    return res.status(400).json({ error: `Domain "${domain}" tidak dapat ditemukan (DNS lookup gagal).` });
  }

  // 2. TCP Latency
  const port = parsed.protocol === 'https:' ? 443 : 80;
  const latency = await measureTcpLatency(domain, port, 3000);

  // 3. HTTP Header Fingerprinting
  let httpCode = 0;
  let serverSoftware = 'Unknown / Hidden';
  try {
    const controller = new AbortController();
    const timer = setTimeout(() => controller.abort(), 5000);
    const response = await fetch(targetUrl, {
      method: 'HEAD',
      redirect: 'follow',
      signal: controller.signal,
      headers: {
        'User-Agent': 'AI-Network-Scanner/1.0'
      }
    });
    clearTimeout(timer);
    httpCode = response.status;
    serverSoftware = response.headers.get('server') || response.headers.get('x-powered-by') || 'Unknown / Hidden';
  } catch {
    // Fallback to GET if HEAD is blocked
    try {
      const controller = new AbortController();
      const timer = setTimeout(() => controller.abort(), 5000);
      const response = await fetch(targetUrl, {
        method: 'GET',
        redirect: 'follow',
        signal: controller.signal
      });
      clearTimeout(timer);
      httpCode = response.status;
      serverSoftware = response.headers.get('server') || response.headers.get('x-powered-by') || 'Unknown / Hidden';
    } catch {
      httpCode = 0;
    }
  }

  // 4. Rule-Based AI Estimator
  let aiScore = 100;
  let predictedHardware = 'Standard Cloud Instance (2 vCPU, 4GB RAM)';
  let networkQuality = 'Excellent';

  if (latency > 300 || latency === -1) {
    aiScore -= 40;
    networkQuality = 'Poor / High Congestion';
  } else if (latency > 150) {
    aiScore -= 20;
    networkQuality = 'Moderate / Average';
  }

  const lowerServer = serverSoftware.toLowerCase();
  if (lowerServer.includes('cloudflare')) {
    predictedHardware = 'Edge CDN Network (Distributed Proxy)';
  } else if (lowerServer.includes('vercel')) {
    predictedHardware = 'Serverless Edge Cloud (Global CDN)';
  } else if (lowerServer.includes('nginx') && latency >= 0 && latency < 50) {
    predictedHardware = 'High-Performance Dedicated Server (SSD, Optimized RAM)';
  } else if (httpCode >= 400 || httpCode === 0) {
    aiScore = 30;
    predictedHardware = 'Server Down / Restricted Access';
  }

  return res.status(200).json({
    domain,
    ip,
    latency,
    http_code: httpCode,
    server_software: serverSoftware,
    ai_score: aiScore,
    network_quality: networkQuality,
    predicted_hardware: predictedHardware
  });
};
