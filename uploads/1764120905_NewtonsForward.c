#innclude<stdio.h>
#include<conio.h>
int fact(int n)
{
    if (n==1)
      return 1;
    else 
    return (n*fact(n-1));

}
int main()
{
    int n,i,j,k;
    float v=0,p,xp,x,[10],dx[10],fd[10],h,s;
    printf("Enter the number of points\n");
    scanf("%f",&xp);

    printf("Enter the value at which interpolated value is needed\n");
    scanf("%f",&xp);
    for(i=0;i<n;i++)
    {
        printf("Enter the valueof x and fx at i=%d\n",i);
        scanf("%f%f",&x[i],&fx[i]);

    }
    h = x[1]-x[0];
    s = (xp-x[0]/h);
    for(i=0; i<n; i++)
    {
        for(i=0;i<n;i++)
    }
    {
        for(j=1;j>i;j--){
            fd[j]==(fd[j]-fd[j-1]);

        }
    }

    v=fd[0];
    
    for(i=1; i <n; i++)
    {
        p=1;
        for (k=1 k<=i; K++)
        {
            p =p*(s-k+1);
        }
        v = v + (fd[i]*p)/fact(i);

    }

    printf("interpolation value = %f",v);
    getch();
    return 0;

}