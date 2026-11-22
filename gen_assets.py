# Генерує public/products.json та SVG-ілюстрації (по одній на авто)
import json
C=[('porsche-911','Porsche','911 Carrera',2024,128500,'Спорткар','#c9ccd3'),
('mercedes-gt-53','Mercedes-AMG','GT 53',2024,112900,'Спорткар','#8fa3b8'),
('bmw-m4','BMW','M4 Competition',2023,94200,'Спорткар','#2f7bd9'),
('ford-mustang','Ford','Mustang GT',2023,58700,'Спорткар','#d93b2f'),
('range-rover','Land Rover','Range Rover Vogue',2024,139400,'Позашляховик','#3f5a4a'),
('audi-q7','Audi','Q7 55 TFSI',2023,76300,'Позашляховик','#6b7480'),
('porsche-macan','Porsche','Macan GTS',2024,98600,'Позашляховик','#e0a526'),
('toyota-camry','Toyota','Camry 3.5 V6',2024,42100,'Седан','#b9bec6'),
('mercedes-e300','Mercedes-Benz','E 300',2024,67500,'Седан','#1f2a38'),
('audi-a6','Audi','A6 45 TFSI',2023,61900,'Седан','#8c2f39'),
('tesla-model-s','Tesla','Model S Plaid',2024,108000,'Електромобіль','#e9edf2'),
('bmw-i4','BMW','i4 eDrive40',2024,89700,'Електромобіль','#3aa6a0')]
B={'Спорткар':('M40 200V178Q60 168 120 160L180 128Q220 112 280 118L340 150Q420 158 445 178V200Z','M190 138L232 122L275 126L318 150H190Z'),
'Седан':('M35 200V172Q50 165 110 158L160 120Q200 108 290 112L340 148Q430 154 448 172V200Z','M168 142L196 122L285 124L322 148Z'),
'Позашляховик':('M38 205V150Q45 140 100 136L130 100Q160 92 380 96L425 136Q448 142 450 160V205Z','M140 130L160 108H370L405 130Z'),
'Електромобіль':('M40 200V176Q70 160 140 150Q190 112 290 114Q360 118 400 150Q448 160 448 184V200Z','M185 144Q215 122 285 124Q335 126 372 146Z')}
def svg(i,b,m,y,p,cat,col):
    body,win=B[cat]
    return f'''<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 480 300" role="img"><title>{b} {m}</title>
<defs><linearGradient id="g" x1="0" y1="0" x2="0" y2="1"><stop offset="0" stop-color="#1d232b"/><stop offset="1" stop-color="#0b0e11"/></linearGradient>
<radialGradient id="r" cx=".5" cy=".75" r=".6"><stop offset="0" stop-color="#ff6b2c" stop-opacity=".28"/><stop offset="1" stop-color="#ff6b2c" stop-opacity="0"/></radialGradient></defs>
<rect width="480" height="300" fill="url(#g)"/><rect width="480" height="300" fill="url(#r)"/>
<text x="24" y="40" font-family="Arial,sans-serif" font-size="22" font-weight="700" fill="#e9edf2">{b} {m}</text>
<text x="24" y="62" font-family="Arial,sans-serif" font-size="14" fill="#93a0b0">{cat} · {y}</text>
<ellipse cx="240" cy="236" rx="200" ry="10" fill="#000" opacity=".45"/>
<path d="{body}" fill="{col}"/><path d="{win}" fill="#0b0e11" opacity=".85"/>
<g fill="#0b0e11" stroke="#2a323c" stroke-width="4"><circle cx="130" cy="202" r="33"/><circle cx="358" cy="202" r="33"/></g>
<g fill="#93a0b0"><circle cx="130" cy="202" r="13"/><circle cx="358" cy="202" r="13"/></g></svg>'''
out=[]
for c in C:
    open(f'public/img/{c[0]}.svg','w',encoding='utf-8').write(svg(*c))
    out.append(dict(id=c[0],name=f'{c[1]} {c[2]}',brand=c[1],year=c[3],price=c[4],category=c[5],image=f'img/{c[0]}.svg'))
json.dump(out,open('public/products.json','w',encoding='utf-8'),ensure_ascii=False,indent=2)
