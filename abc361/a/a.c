#include <stdio.h>
#include <stdlib.h>
#include <string.h>

int main(void)
{
  int n,k,x;
  int a[110];
  scanf("%d %d %d",&n,&k,&x);
  for (int i = 0; i<n;i++) {
	scanf("%d", &a[i]);
  }
  if (k < n) {
	  for (int i=0;i<=k-1;i++) {
		printf("%d ",a[i]);
	  }
	  printf("%d ",x);
	  for (int i=k;i<n-1;i++) {
		printf("%d ",a[i]);
	  }
	  printf("%d\n",a[n-1]);
  } else {
	for (int i =0; i<n;i++) {
		printf("%d ",a[i]);
	}
	printf("%d\n",x);
  }
  return 0;
}
