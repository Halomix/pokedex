// Every built page's path, from site/dist (run the build first). '' is the home page.
const fs = require('fs'), path = require('path');
module.exports = () => {
  const dist = path.resolve(__dirname, '../../site/dist'), out = [];
  const walk = d => fs.readdirSync(d, { withFileTypes: true }).forEach(e => {
    const p = path.join(d, e.name);
    if (e.isDirectory()) walk(p); else if (e.name === 'index.html') out.push(path.relative(dist, d) ? path.relative(dist, d) + '/' : '');
  });
  walk(dist);
  return out.sort();
};
