let goal = 20;
let total=0;
let count=0;
let all="";

function aa (){
     let sub = document.getElementById("name").value;
 let hour =Number (document.getElementById("hour").value);



 total+=hour;
 count++;

 let avg = total/count;

  all +=sub;

  document.getElementById("input").innerText = total ;
   document.getElementById("input").innerHTML +="Average:" + avg;
   document.getElementById("input").innerText +="Subjects:" + all;


   if(total>=0 && total <=5){
    document.getElementById("input").innerText="start studing regularly";


   }
    else if (total>=6 && total <=12){
        document.getElementById("input").innerText="Good";

    }
     else if (total>=13 && total <=19){
         document.getElementById("input").innerText="Almost ready";
     }

      else if (total>=20){
         document.getElementById("input").innerText="weekly goal reached";
      }


}

let b =document.getElementById("btn");
b.addEventListener("click",aa);