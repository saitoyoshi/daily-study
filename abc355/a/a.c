#include <stdio.h>
#include <stdlib.h>
#include <string.h>

int main(void)
{
  int a,b;
  scanf("%d %d",&a,&b);
  if (a ==b) {
	puts("-1");
	return 0;
  }
  printf("%d\n",6-a-b);
  return 0;
}
