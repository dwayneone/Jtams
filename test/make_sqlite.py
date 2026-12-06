import re, sqlite3, sys
out = sys.argv[1]
import os
if os.path.exists(out): os.remove(out)
db = sqlite3.connect(out)
for f in ('db/01_schema.sql', 'db/02_seed.sql'):
    s = open(f).read()
    s = s.replace('INT AUTO_INCREMENT PRIMARY KEY', 'INTEGER PRIMARY KEY AUTOINCREMENT')
    s = re.sub(r'\)\s*ENGINE=InnoDB[^;]*;', ');', s)
    db.executescript(s)
db.commit(); print('sqlite ok')