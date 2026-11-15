from pathlib import Path
from html.parser import HTMLParser
root=Path(__file__).resolve().parents[1]
assert (root/'config/app.example.php').exists()
assert not (root/'config/app.local.php').exists(), 'Secret config must not be packaged'
modules=sorted((root/'public/modules').glob('*/index.html'))
assert len(modules)==10,len(modules)
for module in modules:
    content=module.read_text(encoding='utf8')
    assert '../../assets/css/common.css' in content, module
    assert '../../auth/login.php' in content, module
for file in (root/'public').rglob('*.php'):
    content=file.read_text()
    assert 'app/bootstrap.php' in content or 'app/bootstrap.php' in content.replace('..',''), file
# Snapshot of account schema keys relied on by all student modules
sql=(root/'database/00_core.sql').read_text()
for name in ['users','roles','user_roles','password_hash','student_number','must_change_password']:
    assert name in sql
ignore=(root/'.gitignore').read_text()
assert '/config/app.local.php' in ignore
print('PASS: 10 module pages, link paths, private config rules, DB contract.')
