#include <stdio.h>
#include <stdlib.h>
#include <string.h>

int main(void)
{
  int n,k,x;
  scanf("%d %d",&n,&k);
  int *a = malloc(sizeof(int)*n);
  int cnt = 0;
  for (int i = 0; i < n; i++) {
	scanf("%d",&x);
	if (x % k == 0) {
		a[cnt] = x/k;
		cnt++;
	}
  }
  for (int i = 0; i < cnt -1 ;i++) {
	printf("%d ",a[i]);
  }
  printf("%d\n",a[cnt-1]);
  return 0;
}
