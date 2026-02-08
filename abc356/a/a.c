#include <stdio.h>
#include <stdlib.h>
#include <string.h>

void h(int l, int r, int *a)
{
	int t;
	for (int i = 0; i < (r-l+1) /2;i++) {
		t = a[l-1+i];
		a[l-1+i] = a[r-1-i];
		a[r-1-i] = t;
	}

}
int main(void)
{
  int n,l,r;
  int a[120];
  scanf("%d %d %d", &n,&l,&r);
  for (int i = 1; i <= n; i++) {
	a[i-1] = i;
  }
  h(l,r,a);
  for (int i = 0;i<n-1;i++) {
	printf("%d ",a[i]);
  }
  printf("%d\n",a[n-1]);
  return 0;
}
