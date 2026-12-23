import {readFile} from 'node:fs/promises';import {inflateSync} from 'node:zlib';
export async function pixels(file){
 const b=await readFile(file);let w,h,color,depth,idats=[];
 for(let p=8;p<b.length;){const n=b.readUInt32BE(p),t=b.toString('ascii',p+4,p+8),d=b.subarray(p+8,p+8+n);if(t==='IHDR'){w=d.readUInt32BE(0);h=d.readUInt32BE(4);depth=d[8];color=d[9];}if(t==='IDAT')idats.push(d);p+=12+n;}
 if(depth!==8||![2,6].includes(color))throw Error('Unsupported PNG '+color+'/'+depth);
 const channels=color===6?4:3,stride=w*channels,raw=inflateSync(Buffer.concat(idats)),out=Buffer.alloc(stride*h);
 const paeth=(a,b,c)=>{const p=a+b-c,pa=Math.abs(p-a),pb=Math.abs(p-b),pc=Math.abs(p-c);return pa<=pb&&pa<=pc?a:pb<=pc?b:c;};
 for(let y=0,from=0;y<h;y++){const filter=raw[from++];for(let x=0;x<stride;x++){const a=x>=channels?out[y*stride+x-channels]:0,up=y?out[(y-1)*stride+x]:0,ul=y&&x>=channels?out[(y-1)*stride+x-channels]:0;out[y*stride+x]=(raw[from++]+[0,a,up,Math.floor((a+up)/2),paeth(a,up,ul)][filter])&255;}}
 return {w,h,channels,data:out};
}
export async function compare(a,b){
 const x=await pixels(a),y=await pixels(b);if(x.w!==y.w||x.h!==y.h)throw Error('Different image dimensions');
 let count=0,minX=x.w,minY=x.h,maxX=0,maxY=0,maxDelta=0;
 for(let j=0;j<x.h;j++)for(let i=0;i<x.w;i++){let changed=false;for(let k=0;k<3;k++){const delta=Math.abs(x.data[(j*x.w+i)*x.channels+k]-y.data[(j*y.w+i)*y.channels+k]);if(delta)changed=true;maxDelta=Math.max(maxDelta,delta);}if(changed){count++;minX=Math.min(minX,i);minY=Math.min(minY,j);maxX=Math.max(maxX,i);maxY=Math.max(maxY,j);}}
 return {identical:count===0,changedPixels:count,totalPixels:x.w*x.h,bounds:count?[minX,minY,maxX,maxY]:null,maxDelta};
}

