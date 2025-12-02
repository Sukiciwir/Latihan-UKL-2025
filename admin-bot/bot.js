const express = require('express');
const puppeteer = require('puppeteer');

const app = express();
const PORT = 3000;

// Simulate admin visiting the stored XSS page
async function visitStoredXSS() {
    console.log('Admin bot: Starting browser...');
    
    const browser = await puppeteer.launch({
        headless: true, // Set to false if you want to see the browser
        args: ['--no-sandbox', '--disable-setuid-sandbox']
    });
    
    const page = await browser.newPage();
    
    // Set user agent to simulate admin browser
    await page.setUserAgent('Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/91.0.4472.124 Safari/537.36 UKL2025-Admin-Bot');
    
    try {
        console.log('Admin bot: Visiting stored XSS challenge...');
        // Visit the stored XSS page where payloads might be present
        await page.goto('http://stored-xss:80', { 
            waitUntil: 'networkidle2',
            timeout: 10000 
        });
        
        console.log('Admin bot: Waiting for page to load...');
        await page.waitForTimeout(3000); // Wait 3 seconds to allow any XSS to execute
        
        console.log('Admin bot: Page visited successfully. XSS payloads would execute here if present.');
        
        // Get page title and URL as confirmation
        const title = await page.title();
        const url = page.url();
        console.log(`Admin bot: Page title: ${title}`);
        console.log(`Admin bot: Page URL: ${url}`);
        
    } catch (error) {
        console.error('Admin bot: Error visiting page:', error.message);
    } finally {
        await browser.close();
        console.log('Admin bot: Browser closed.');
    }
}

// Endpoint to trigger the bot manually
app.get('/visit', async (req, res) => {
    res.send('Admin bot triggered. Check console for details.');
    
    // Run the bot in the background
    visitStoredXSS().catch(console.error);
});

// Health check endpoint
app.get('/', (req, res) => {
    res.send('UKL 2025 Admin Bot is running. Visit /visit to trigger the bot.');
});

// Start server and run bot periodically
app.listen(PORT, () => {
    console.log(`Admin bot server running on http://localhost:${PORT}`);
    
    // Visit the stored XSS page every 30 seconds
    console.log('Admin bot: Starting periodic visits...');
    setInterval(() => {
        visitStoredXSS().catch(console.error);
    }, 30000); // Every 30 seconds
});

module.exports = app;