"""Build a credential-free TTTM2113 release with separate Final tables."""
from pathlib import Path
import re
import sys

source = Path(__file__).resolve().parents[1]
target = Path(sys.argv[1]).resolve()
schema = target.parent / (target.name + '.sql')
if schema.exists() or schema.is_symlink():
    sys.exit('Choose a new target. The SQL file already exists.')
target.mkdir(exist_ok=False)
tables = re.compile(rb'\btbl_(products|customers|staffs|orders|orders_details)_a215501\b')

def isolate(data):
    return tables.sub(rb'tbl_final_\1_a215501', data)

files = ['index.php', '.htaccess', 'images/uploads/.htaccess', 'js/list.js']
for folder in ['controllers', 'core', 'models', 'views']:
    files.extend(str(p.relative_to(source)) for p in (source / folder).glob('*.php'))
files.extend(str(p.relative_to(source)) for p in (source / 'images').glob('*.png'))
for name in files:
    if Path(name).name in {'config.php', 'activation.php', 'package.php'}:
        continue
    path = target / name
    path.parent.mkdir(parents=True, exist_ok=True)
    data = (source / name).read_bytes()
    path.write_bytes(isolate(data) if name.startswith('models/') else data)

# Keep the database schema separate from the files served by Apache.
with schema.open('xb') as output:
    output.write(isolate((source / 'schema.sql').read_bytes()))
print(len(files), 'web files prepared')
