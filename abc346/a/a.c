#include <stdio.h>
#include <stdlib.h>
#include <string.h>

int main(void)
{
  int n;
  scanf("%d",&n);
  int *a = malloc(sizeof(int) * n);
  for (int i = 0; i < n; i++) {
	scanf("%d",&a[i]);
  }
  for (int i = 0; i < n - 2; i++) {
	printf("%d ",a[i]*a[i+1]);
  }
  printf("%d\n",a[n-2]*a[n-1]);
  return 0;
}
